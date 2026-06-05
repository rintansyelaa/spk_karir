import pandas as pd
from sklearn.neighbors import KNeighborsClassifier
import sys
import json

# Ambil input dari PHP
c1 = float(sys.argv[1])
c2 = float(sys.argv[2])
c3 = float(sys.argv[3])
c4 = float(sys.argv[4])
c5 = float(sys.argv[5])

# Load dataset
data = pd.read_csv("python/dataset.csv")

# Data training
X = data[['c1','c2','c3','c4','c5']]
y = data['karir']

# Model KNN
model = KNeighborsClassifier(n_neighbors=3)

# Training
model.fit(X, y)

# Prediksi
hasil = model.predict([[c1,c2,c3,c4,c5]])

# Output JSON
print(json.dumps({
    "prediksi": hasil[0]
}))