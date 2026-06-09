# detector.py
import cv2
import numpy as np
import tensorflow as tf
import os

# Path model & label
BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODEL_PATH = os.path.join(BASE_DIR, 'models', 'sibi_model.tflite')
LABEL_PATH = os.path.join(BASE_DIR, 'models', 'labels.txt')

# Load TFLite model
interpreter = tf.lite.Interpreter(model_path=MODEL_PATH)
interpreter.allocate_tensors()
input_details = interpreter.get_input_details()
output_details = interpreter.get_output_details()

# Load labels
with open(LABEL_PATH, 'r') as f:
    labels = [line.strip() for line in f.readlines()]

def predict_frame(frame):
    """
    Input: BGR frame dari OpenCV
    Output: dict {
        hand_detected: bool,
        label: str,
        confidence: float,
        box: dict(x,y,width,height) untuk frontend,
        frame: BGR frame dengan bounding box & text (opsional)
    }
    """
    # Bounding box awal di frame (contoh deteksi area tangan)
    x1, y1 = 150, 50
    x2, y2 = 450, 350
    h, w, _ = frame.shape
    x1 = max(0, min(x1, w))
    x2 = max(0, min(x2, w))
    y1 = max(0, min(y1, h))
    y2 = max(0, min(y2, h))

    roi = frame[y1:y2, x1:x2]

    hand_detected = False
    predicted_label = "No hand detected"
    confidence = 0.0

    if roi.size != 0:
        # Deteksi tangan sederhana (HSV skin)
        hsv = cv2.cvtColor(roi, cv2.COLOR_BGR2HSV)
        lower_skin = np.array([0, 20, 70], dtype=np.uint8)
        upper_skin = np.array([20, 255, 255], dtype=np.uint8)
        mask = cv2.inRange(hsv, lower_skin, upper_skin)
        mask = cv2.GaussianBlur(mask, (5,5), 0)
        contours, _ = cv2.findContours(mask, cv2.RETR_TREE, cv2.CHAIN_APPROX_SIMPLE)

        for cnt in contours:
            area = cv2.contourArea(cnt)
            if area > 2000:
                hand_detected = True
                break

        if hand_detected:
            # Preprocess ROI untuk model
            img = cv2.resize(roi, (224,224))
            img = cv2.cvtColor(img, cv2.COLOR_BGR2RGB)
            img = img.astype(np.float32)/127.5 - 1.0
            img = np.expand_dims(img, axis=0)

            interpreter.set_tensor(input_details[0]['index'], img)
            interpreter.invoke()
            output_data = interpreter.get_tensor(output_details[0]['index'])

            pred_index = int(np.argmax(output_data[0]))
            confidence = float(np.max(output_data[0]))
            predicted_label = labels[pred_index]

    # Gambar bounding box dan teks di frame (opsional)
    color = (0,255,0) if hand_detected else (0,0,255)
    text = f"{predicted_label}: {confidence:.2f}" if hand_detected else "Tangan tidak terdeteksi"
    cv2.rectangle(frame, (x1,y1), (x2,y2), color, 2)
    cv2.putText(frame, text, (x1, y1-10),
                cv2.FONT_HERSHEY_SIMPLEX, 0.7, color, 2)

    # Kirim koordinat bounding box ke frontend
    box = {'x': x1, 'y': y1, 'width': x2-x1, 'height': y2-y1}

    return {
        'hand_detected': hand_detected,
        'label': predicted_label,
        'confidence': confidence,
        'box': box,
        'frame': frame  # opsional, bisa diencode ke base64 jika ingin kirim ke frontend
    }