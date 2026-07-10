import pandas as pd
from sklearn.ensemble import RandomForestClassifier
from sklearn.model_selection import train_test_split
from sklearn.metrics import classification_report
import pickle

df = pd.read_csv('dataset.csv')

X = df[['guests', 'total_price', 'room_type', 'duration_nights', 'month']]
y = df['cancelled']

X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)

model = RandomForestClassifier(n_estimators=100, random_state=42)
model.fit(X_train, y_train)

print(f"Précision : {model.score(X_test, y_test) * 100:.1f}%")
print(classification_report(y_test, model.predict(X_test)))

pickle.dump(model, open('model.pkl', 'wb'))
print("Modèle sauvegardé : model.pkl")
