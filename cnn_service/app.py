from flask import Flask, request, jsonify
import tensorflow as tf
from tensorflow.keras import layers, applications
import numpy as np
from PIL import Image
import io

app = Flask(__name__)

IMG_SIZE = (224, 224)

CLASS_NAMES = ["Anthracnose", "Bacterial Rot", "Bukan Sawo", "Healthy", "Sap Bleeding"]
NUM_CLASSES = len(CLASS_NAMES)
WEIGHTS_PATH = "vgg16_extracted/model.weights.h5"

data_augmentation = tf.keras.Sequential([
    layers.RandomFlip("horizontal"),
    layers.RandomRotation(0.15),
    layers.RandomZoom(0.15),
    layers.RandomContrast(0.1),
], name="data_augmentation")

base_model = applications.VGG16(
    input_shape=IMG_SIZE + (3,),
    include_top=False,
    weights=None,
)
base_model.trainable = False

inputs = tf.keras.Input(shape=IMG_SIZE + (3,))
x = data_augmentation(inputs)
x = applications.vgg16.preprocess_input(x)
x = base_model(x, training=False)
x = layers.GlobalAveragePooling2D()(x)
x = layers.Dropout(0.3)(x)
outputs = layers.Dense(NUM_CLASSES, activation='softmax')(x)

model = tf.keras.Model(inputs, outputs)
model.load_weights(WEIGHTS_PATH)

print("Model VGG16 berhasil dimuat. Kelas:", CLASS_NAMES)

def siapkan_gambar(data):
    try:
        img = tf.io.decode_image(data, channels=3, expand_animations=False)
    except Exception:
        # cadangan untuk format yang tidak dikenali decoder TF (mis. JPEG CMYK)
        img = np.array(Image.open(io.BytesIO(data)).convert("RGB"))
    img = tf.image.resize(img, IMG_SIZE, method="bilinear")
    return np.expand_dims(img.numpy().astype(np.float32), axis=0)
@app.route("/predict", methods=["POST"])
def predict():
    if "gambar" not in request.files:
        return jsonify({"error": "Tidak ada file gambar pada request"}), 400

    try:
        arr = siapkan_gambar(request.files["gambar"].read())
    except Exception:
        return jsonify({"error": "File bukan gambar yang valid"}), 400

    preds = model.predict(arr, verbose=0)[0]
    class_idx = int(np.argmax(preds))

    return jsonify({
        "result": CLASS_NAMES[class_idx],
        "confidence": round(float(preds[class_idx]) * 100, 2),
    })

@app.route("/health", methods=["GET"])
def health():
    return jsonify({"status": "ok", "classes": CLASS_NAMES})


if __name__ == "__main__":
    app.run(host="127.0.0.1", port=5000)
