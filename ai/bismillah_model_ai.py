import sys
import pickle
import pandas as pd

# LOAD MODEL
with open("ai/rf_model.pkl", "rb") as f:
    model = pickle.load(f)

# LOAD FITUR
fitur = pickle.load(open("ai/fitur.pkl", "rb"))

# AMBIL DATA DARI PHP
input_data = {}

for i, col in enumerate(fitur):
    input_data[col] = float(sys.argv[i+1])

# BUAT DATAFRAME
df = pd.DataFrame([input_data])

# PREDIKSI
hasil = model.predict(df)

# MAPPING HASIL
reverse_map = {
    0:'SEHAT',
    1:'HIPERTENSI',
    2:'DYSPEPSIA',
    3:'TYPHOID',
    4:'BACTERIAL INFECTION',
    5:'DM TIPE 2',
    6:'VIRAL INFECTION',
    7:'DIARE AKUT',
    8:'MIGRAIN AURA',
    9:'BRONCHITIS',
    10:'DHF'
}

print(reverse_map.get(hasil[0], "UNKNOWN"))