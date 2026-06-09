# app.py
from flask import Flask, request, jsonify
from flask_cors import CORS
import base64
import cv2
import numpy as np
from detector import predict_frame

app = Flask(__name__)
CORS(app)  # Allow cross-origin (Laravel frontend)

@app.route("/predict", methods=["POST"])
def predict():
    data = request.get_json()

    if not data or 'image' not in data:
        return jsonify({'success': False, 'message': 'Image not found'}), 400

    # Decode base64 image
    img_b64 = data['image'].split(',')[1]
    img_bytes = base64.b64decode(img_b64)
    nparr = np.frombuffer(img_bytes, np.uint8)
    frame = cv2.imdecode(nparr, cv2.IMREAD_COLOR)

    # Prediksi
    result = predict_frame(frame)

    return jsonify({
        'success': True,
        'hand_detected': result['hand_detected'],
        'label': result['label'],
        'confidence': result['confidence'],
        'box': result['box']
    })

if __name__ == "__main__":
    app.run(host="127.0.0.1", port=5000, debug=True)