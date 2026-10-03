# SawoVision — CNN Service (VGG16)

## Setup
1. `pip install -r requirements.txt`
2. Download model terlatih dari: [https://drive.google.com/file/d/1AwMdS5AOB92mpBT3CBm_bqRFS4nQ8yUN/view?usp=sharing]
3. Extract hasil download-nya, pastikan ada file `model.weights.h5` di dalam folder `vgg16_extracted/` (sejajar dengan `app.py`)
4. Jalankan: `python app.py`
5. Service jalan di `http://127.0.0.1:5000`, cek lewat `http://127.0.0.1:5000/health`
