import sys
import json
import numpy as np
import tensorflow as tf
from tensorflow.keras.models import load_model
from tensorflow.keras.preprocessing import image
import os

# Matikan log tensorflow agar output bersih (hanya JSON saja)
os.environ['TF_CPP_MIN_LOG_LEVEL'] = '3'

def predict():
    try:
        # 1. Ambil path gambar dari argumen Laravel
        img_path = sys.argv[1]
        
        # 2. Load Model yang sudah didownload dari Colab
        # Pastikan file model.h5 ada di folder yang sama dengan file ini
        model_path = os.path.join(os.path.dirname(__file__), 'model.h5')
        model = load_model(model_path)
        
        # 3. Preprocessing Gambar (Samakan dengan spek training kamu: 150x150)
        img = image.load_img(img_path, target_size=(150, 150))
        img_array = image.img_to_array(img)
        img_array = np.expand_dims(img_array, axis=0)
        img_array /= 255.0  # Rescale seperti di ImageDataGenerator

        # 4. Prediksi
        predictions = model.predict(img_array, verbose=0)
        
        # Urutan kelas sesuai dataset Intel
        classes = ['buildings', 'forest', 'glacier', 'mountain', 'sea', 'street']
        
        # Cari hasil tertinggi
        top_idx = np.argmax(predictions[0])
        top_label = classes[top_idx]
        top_score = float(predictions[0][top_idx] * 100)

        # 5. Susun semua probabilitas untuk bar progress
        all_classes = []
        for i in range(len(classes)):
            all_classes.append({
                "name": classes[i].upper(),
                "score": round(float(predictions[0][i] * 100), 2)
            })

        # Urutkan dari yang tertinggi ke terendah
        all_classes = sorted(all_classes, key=lambda x: x['score'], reverse=True)

        # Output JSON untuk dibaca PHP
        output = {
            "status": "success",
            "top_label": top_label.upper(),
            "confidence": round(top_score, 1),
            "classes": all_classes
        }
        print(json.dumps(output))

    except Exception as e:
        print(json.dumps({"status": "error", "message": str(e)}))

if __name__ == "__main__":
    predict()