# SawoVision — CNN Service (VGG16)

## Setup
1. `pip install -r requirements.txt`
2. Download model terlatih dari: [TEMPEL LINK GOOGLE DRIVE DI SINI]
3. Extract hasil download-nya, pastikan ada file `model.weights.h5` di dalam folder `vgg16_extracted/` (sejajar dengan `app.py`)
4. Jalankan: `python app.py`
5. Service jalan di `http://127.0.0.1:5000`, cek lewat `http://127.0.0.1:5000/health`