import sys
import pickle
import pandas as pd
import warnings
warnings.filterwarnings("ignore")

# =========================
# LOAD MODEL
# =========================
model = pickle.load(open("ai/rf_model.pkl", "rb"))

# =========================
# FITUR (HARUS SAMA URUTAN DENGAN PHP)
# =========================
features = [
'usia','sistolik','diastolik','nadi','respirasi',
'suhu','spo2','GDS','bb','tb',
'cemas','syok','sakit_kepala','pusing','mudah_lelah','sesak_nafas',
'bab_cair','bab_lendir_darah','diare','batuk','pilek','kejang','demam',
'bengkak_bahu','nyeri_tenggorokan','nyeri_ulu_hati','nyeri_perut',
'nyeri_dada','nyeri_pinggang','mual','muntah','lemas','tidak_nafsu_makan',
'mimisan','kaki_tangan_kaku','badan_ngilu','mata_perih','penurunan_kesadaran',
'kesemutan','stroke','ada_luka','tidak_bisa_berdiri','gusi_bengkak',
'badan_kuning','sering_haus','keringet_dingin','insomnia'
]

# =========================
# INPUT DARI PHP
# =========================
# input_data = [float(x) for x in sys.argv[1:]]
raw = sys.argv[1:]

clean = []

for x in raw:
    if x == '' or x is None:
        clean.append(0)
    else:
        clean.append(x)

input_data = [float(x) for x in clean]
# =========================
# DATAFRAME
# =========================
data = pd.DataFrame([input_data], columns=features)

# =========================
# PREDIKSI
# =========================
hasil = model.predict(data)[0]

# =========================
# LABEL DIAGNOSA
# =========================
diagnosa = {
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

print(diagnosa.get(hasil, "UNKNOWN"))