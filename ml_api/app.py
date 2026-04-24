"""
Disease Prediction Flask API
Serves ML model predictions via REST endpoints
"""

from flask import Flask, request, jsonify
from flask_cors import CORS
import joblib
import numpy as np
import os

app = Flask(__name__)
CORS(app)

MODELS_DIR = os.path.join(os.path.dirname(__file__), 'models')

# Load models at startup
models = {}

def load_models():
    """Load all trained models, scalers, and feature lists"""
    global models
    for disease in ['diabetes', 'heart']:
        model_path = os.path.join(MODELS_DIR, f'{disease}_model.pkl')
        scaler_path = os.path.join(MODELS_DIR, f'{disease}_scaler.pkl')
        features_path = os.path.join(MODELS_DIR, f'{disease}_features.pkl')
        
        if os.path.exists(model_path):
            models[disease] = {
                'model': joblib.load(model_path),
                'scaler': joblib.load(scaler_path),
                'features': joblib.load(features_path),
            }
            print(f"✅ Loaded {disease} model")
        else:
            print(f"⚠️ Model not found for {disease}. Run train_models.py first.")


@app.route('/api/health', methods=['GET'])
def health_check():
    """Health check endpoint"""
    available = list(models.keys())
    return jsonify({
        'status': 'ok',
        'models_loaded': available,
        'message': 'Disease Prediction API is running'
    })


@app.route('/api/predict/<disease>', methods=['POST'])
def predict(disease):
    """
    Predict disease risk level
    
    Expects JSON body with feature values
    Returns: risk_level (0=Low, 1=Medium, 2=High), probabilities, and risk label
    """
    if disease not in models:
        return jsonify({
            'error': f'Model for "{disease}" not found. Available: {list(models.keys())}'
        }), 404
    
    try:
        data = request.get_json()
        if not data:
            return jsonify({'error': 'No JSON data provided'}), 400
        
        model_info = models[disease]
        features = model_info['features']
        
        # Extract feature values in correct order
        feature_values = []
        missing = []
        for feat in features:
            if feat in data:
                feature_values.append(float(data[feat]))
            else:
                missing.append(feat)
        
        if missing:
            return jsonify({
                'error': f'Missing required features: {missing}',
                'required_features': features
            }), 400
        
        # Scale and predict
        X = np.array([feature_values])
        X_scaled = model_info['scaler'].transform(X)
        
        prediction = int(model_info['model'].predict(X_scaled)[0])
        probabilities = model_info['model'].predict_proba(X_scaled)[0].tolist()
        
        risk_labels = {0: 'Low Risk', 1: 'Medium Risk', 2: 'High Risk'}
        risk_colors = {0: '#10b981', 1: '#f59e0b', 2: '#ef4444'}
        risk_icons = {0: '✅', 1: '⚠️', 2: '❌'}
        
        return jsonify({
            'success': True,
            'disease': disease,
            'prediction': prediction,
            'risk_label': risk_labels[prediction],
            'risk_color': risk_colors[prediction],
            'risk_icon': risk_icons[prediction],
            'probabilities': {
                'low_risk': round(probabilities[0] * 100, 2),
                'medium_risk': round(probabilities[1] * 100, 2),
                'high_risk': round(probabilities[2] * 100, 2),
            },
            'input_data': data
        })
        
    except Exception as e:
        return jsonify({'error': str(e)}), 500


@app.route('/api/features/<disease>', methods=['GET'])
def get_features(disease):
    """Get required features for a disease model"""
    if disease not in models:
        return jsonify({'error': f'Model for "{disease}" not found'}), 404
    
    feature_info = {
        'diabetes': {
            'age': {'label': 'Age', 'type': 'number', 'min': 1, 'max': 120, 'placeholder': 'e.g. 45', 'unit': 'years'},
            'glucose': {'label': 'Glucose Level', 'type': 'number', 'min': 0, 'max': 500, 'placeholder': 'e.g. 120', 'unit': 'mg/dL'},
            'blood_pressure': {'label': 'Blood Pressure (Diastolic)', 'type': 'number', 'min': 0, 'max': 200, 'placeholder': 'e.g. 72', 'unit': 'mmHg'},
            'bmi': {'label': 'BMI', 'type': 'number', 'min': 10, 'max': 70, 'placeholder': 'e.g. 25.5', 'unit': 'kg/m²', 'step': '0.1'},
            'insulin': {'label': 'Insulin Level', 'type': 'number', 'min': 0, 'max': 900, 'placeholder': 'e.g. 80', 'unit': 'µU/mL'},
            'skin_thickness': {'label': 'Skin Thickness', 'type': 'number', 'min': 0, 'max': 100, 'placeholder': 'e.g. 29', 'unit': 'mm'},
            'pregnancies': {'label': 'Number of Pregnancies', 'type': 'number', 'min': 0, 'max': 20, 'placeholder': 'e.g. 2', 'unit': ''},
            'dpf': {'label': 'Diabetes Pedigree Function', 'type': 'number', 'min': 0, 'max': 3, 'placeholder': 'e.g. 0.47', 'unit': '', 'step': '0.01'},
        },
        'heart': {
            'age': {'label': 'Age', 'type': 'number', 'min': 1, 'max': 120, 'placeholder': 'e.g. 55', 'unit': 'years'},
            'sex': {'label': 'Sex', 'type': 'select', 'options': [{'value': 0, 'label': 'Female'}, {'value': 1, 'label': 'Male'}]},
            'chest_pain': {'label': 'Chest Pain Type', 'type': 'select', 'options': [
                {'value': 0, 'label': 'Typical Angina'},
                {'value': 1, 'label': 'Atypical Angina'},
                {'value': 2, 'label': 'Non-Anginal Pain'},
                {'value': 3, 'label': 'Asymptomatic'}
            ]},
            'resting_bp': {'label': 'Resting Blood Pressure', 'type': 'number', 'min': 60, 'max': 250, 'placeholder': 'e.g. 130', 'unit': 'mmHg'},
            'cholesterol': {'label': 'Cholesterol', 'type': 'number', 'min': 100, 'max': 600, 'placeholder': 'e.g. 240', 'unit': 'mg/dL'},
            'fasting_bs': {'label': 'Fasting Blood Sugar > 120', 'type': 'select', 'options': [{'value': 0, 'label': 'No (< 120 mg/dL)'}, {'value': 1, 'label': 'Yes (≥ 120 mg/dL)'}]},
            'max_hr': {'label': 'Max Heart Rate', 'type': 'number', 'min': 60, 'max': 220, 'placeholder': 'e.g. 150', 'unit': 'bpm'},
            'exercise_angina': {'label': 'Exercise Induced Angina', 'type': 'select', 'options': [{'value': 0, 'label': 'No'}, {'value': 1, 'label': 'Yes'}]},
        }
    }
    
    return jsonify({
        'disease': disease,
        'features': model_info['features'] if (model_info := models.get(disease)) else [],
        'feature_info': feature_info.get(disease, {})
    })


if __name__ == '__main__':
    load_models()
    print("\n🚀 Disease Prediction API running on http://127.0.0.1:5000")
    app.run(host='127.0.0.1', port=5000, debug=True)
