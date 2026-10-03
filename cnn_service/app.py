from flask import Flask, request, jsonify
import tensorflow as tf
from tensorflow.keras import layers, applications
import numpy as np
from PIL import Image
import io

app = Flask(__name__)

IMG_SIZE = (224, 224)
CLASS_NAMES = ["Anthracnose", "Bacterial Rot", "Healthy", "Sap Bleeding"]  # SESUAIKAN urutan sesuai cetakan notebook
NUM_CLASSES = len(CLASS_NAMES)
WEIGHTS_PATH = "vgg16_extracted/model.weights.h5"

# Arsitektur ini HARUS persis sama dengan yang dipakai saat training
# (lihat bagian "3. Bangun model VGG16" di notebook), termasuk data_augmentation-nya,
# supaya load_weights bisa mencocokkan setiap layer dengan benar.
data_augmentation = tf.keras.Sequential([
    layers.RandomFlip("horizontal"),
    layers.RandomRotation(0.15),
    layers.RandomZoom(0.15),
    layers.RandomContrast(0.1),
], name="data_augmentation")

base_model = applications.VGG16(
    input_shape=IMG_SIZE + (3,),
    include_top=False,
    weights=None,  # tidak perlu download ImageNet -- bobotnya akan ditimpa load_weights
)
base_model.trainable = False

inputs = tf.keras.Input(shape=IMG_SIZE + (3,))
x = data_augmentation(inputs)
x = applications.vgg16.preprocess_input(x)
x = base_model(x, training=False)
x = layers.GlobalAveragePooling2D()(x)
x = layers.Dropout(0.3)(x)
x = layers.Dense(256, activation='relu')(x)
x = layers.Dropout(0.3)(x)
outputs = layers.Dense(NUM_CLASSES, activation='softmax')(x)

model = tf.keras.Model(inputs, outputs)
model.load_weights(WEIGHTS_PATH)

print("Model VGG16 berhasil dimuat lewat load_weights.")


@app.route("/predict", methods=["POST"])
def predict():
    if "gambar" not in request.files:
        return jsonify({"error": "Tidak ada file gambar pada request"}), 400

    file = request.files["gambar"]
    image = Image.open(io.BytesIO(file.read())).convert("RGB").resize(IMG_SIZE)

    # Jangan panggil preprocess_input di sini -- itu sudah jadi bagian
    # dari arsitektur model di atas. Kirim saja piksel mentah (0-255).
    arr = np.expand_dims(np.array(image, dtype=np.float32), axis=0)

    preds = model.predict(arr)[0]
    class_idx = int(np.argmax(preds))

    return jsonify({
        "result": CLASS_NAMES[class_idx],
        "confidence": round(float(preds[class_idx]) * 100, 2),
    })


@app.route("/health", methods=["GET"])
def health():
    return jsonify({"status": "ok"})


if __name__ == "__main__":
    app.run(host="0.0.0.0", port=5000)