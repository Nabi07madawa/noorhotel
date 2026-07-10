from flask import Flask, request, jsonify
import pickle
import numpy as np

app = Flask(__name__)
model = pickle.load(open('model.pkl', 'rb'))

@app.route('/predict/cancellation', methods=['POST'])
def predict_cancellation():
    data = request.json

    features = [[
        data['guests'],
        data['total_price'],
        data['room_type'],       # 0=standard, 1=deluxe, 2=suite
        data['duration_nights'],
        data['month']
    ]]

    prediction  = model.predict(features)[0]
    probability = model.predict_proba(features)[0][1]

    return jsonify({
        'will_cancel': bool(prediction),
        'probability': round(float(probability) * 100, 1),
        'risk_level':  'Eleve' if probability > 0.6 else ('Moyen' if probability > 0.3 else 'Faible')
    })

if __name__ == '__main__':
    app.run(port=8001, debug=True)
