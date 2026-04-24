"""
Disease Prediction - Model Training Script
Trains ML models for Diabetes and Heart Disease prediction
Uses synthetic data based on real-world medical parameter distributions
"""

import numpy as np
import pandas as pd
from sklearn.ensemble import RandomForestClassifier, GradientBoostingClassifier
from sklearn.linear_model import LogisticRegression
from sklearn.model_selection import train_test_split
from sklearn.preprocessing import StandardScaler
from sklearn.metrics import accuracy_score, classification_report
import joblib
import os

np.random.seed(42)

def generate_diabetes_data(n=2000):
    """Generate synthetic diabetes dataset based on Pima Indians patterns"""
    data = {
        'age': np.random.randint(21, 81, n),
        'glucose': np.random.normal(120, 32, n).clip(44, 199),
        'blood_pressure': np.random.normal(72, 12, n).clip(24, 122),
        'bmi': np.random.normal(32, 8, n).clip(18, 67),
        'insulin': np.random.normal(80, 100, n).clip(0, 846),
        'skin_thickness': np.random.normal(29, 10, n).clip(0, 99),
        'pregnancies': np.random.randint(0, 17, n),
        'dpf': np.random.normal(0.47, 0.33, n).clip(0.08, 2.42),  # Diabetes Pedigree Function
    }
    
    df = pd.DataFrame(data)
    
    # Create realistic target based on medical rules
    risk_score = (
        (df['glucose'] > 140).astype(int) * 3 +
        (df['bmi'] > 30).astype(int) * 2 +
        (df['age'] > 45).astype(int) * 1.5 +
        (df['blood_pressure'] > 90).astype(int) * 1 +
        (df['insulin'] > 166).astype(int) * 1 +
        (df['dpf'] > 0.5).astype(int) * 1.5 +
        (df['pregnancies'] > 6).astype(int) * 0.5 +
        np.random.normal(0, 1, n) * 0.5
    )
    
    # 0 = Low Risk, 1 = Medium Risk, 2 = High Risk
    df['risk_level'] = pd.cut(risk_score, bins=[-np.inf, 2, 5, np.inf], labels=[0, 1, 2]).astype(int)
    
    return df


def generate_heart_data(n=2000):
    """Generate synthetic heart disease dataset"""
    data = {
        'age': np.random.randint(29, 77, n),
        'sex': np.random.randint(0, 2, n),  # 0=Female, 1=Male
        'chest_pain': np.random.randint(0, 4, n),  # 0-3
        'resting_bp': np.random.normal(132, 18, n).clip(94, 200),
        'cholesterol': np.random.normal(247, 52, n).clip(126, 564),
        'fasting_bs': np.random.randint(0, 2, n),  # 0=<120, 1=>=120
        'max_hr': np.random.normal(150, 23, n).clip(71, 202),
        'exercise_angina': np.random.randint(0, 2, n),
    }
    
    df = pd.DataFrame(data)
    
    risk_score = (
        (df['age'] > 55).astype(int) * 2 +
        (df['sex'] == 1).astype(int) * 1 +
        (df['chest_pain'] >= 2).astype(int) * 2 +
        (df['resting_bp'] > 140).astype(int) * 1.5 +
        (df['cholesterol'] > 240).astype(int) * 2 +
        (df['fasting_bs'] == 1).astype(int) * 1.5 +
        (df['max_hr'] < 120).astype(int) * 1.5 +
        (df['exercise_angina'] == 1).astype(int) * 2 +
        np.random.normal(0, 1, n) * 0.5
    )
    
    df['risk_level'] = pd.cut(risk_score, bins=[-np.inf, 3, 7, np.inf], labels=[0, 1, 2]).astype(int)
    
    return df


def train_and_save_model(X, y, model_name, feature_names):
    """Train model and save with scaler"""
    X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)
    
    # Scale features
    scaler = StandardScaler()
    X_train_scaled = scaler.fit_transform(X_train)
    X_test_scaled = scaler.transform(X_test)
    
    # Train Random Forest
    rf_model = RandomForestClassifier(n_estimators=100, max_depth=10, random_state=42)
    rf_model.fit(X_train_scaled, y_train)
    rf_pred = rf_model.predict(X_test_scaled)
    rf_acc = accuracy_score(y_test, rf_pred)
    
    # Train Gradient Boosting
    gb_model = GradientBoostingClassifier(n_estimators=100, max_depth=5, random_state=42)
    gb_model.fit(X_train_scaled, y_train)
    gb_pred = gb_model.predict(X_test_scaled)
    gb_acc = accuracy_score(y_test, gb_pred)
    
    # Pick best model
    if rf_acc >= gb_acc:
        best_model = rf_model
        best_acc = rf_acc
        best_name = "Random Forest"
    else:
        best_model = gb_model
        best_acc = gb_acc
        best_name = "Gradient Boosting"
    
    print(f"\n{'='*50}")
    print(f"Model: {model_name}")
    print(f"Best Algorithm: {best_name}")
    print(f"Accuracy: {best_acc:.4f}")
    print(f"{'='*50}")
    print(classification_report(y_test, best_model.predict(X_test_scaled), 
                                 target_names=['Low Risk', 'Medium Risk', 'High Risk']))
    
    # Save model and scaler
    models_dir = os.path.join(os.path.dirname(__file__), 'models')
    os.makedirs(models_dir, exist_ok=True)
    
    joblib.dump(best_model, os.path.join(models_dir, f'{model_name}_model.pkl'))
    joblib.dump(scaler, os.path.join(models_dir, f'{model_name}_scaler.pkl'))
    joblib.dump(feature_names, os.path.join(models_dir, f'{model_name}_features.pkl'))
    
    print(f"✅ Model saved: {model_name}")
    return best_acc


if __name__ == '__main__':
    print("🧬 Training Disease Prediction Models...")
    print("=" * 50)
    
    # --- Diabetes Model ---
    print("\n📊 Generating Diabetes Dataset...")
    diabetes_df = generate_diabetes_data(2000)
    diabetes_features = ['age', 'glucose', 'blood_pressure', 'bmi', 'insulin', 'skin_thickness', 'pregnancies', 'dpf']
    X_diabetes = diabetes_df[diabetes_features].values
    y_diabetes = diabetes_df['risk_level'].values
    diabetes_acc = train_and_save_model(X_diabetes, y_diabetes, 'diabetes', diabetes_features)
    
    # --- Heart Disease Model ---
    print("\n📊 Generating Heart Disease Dataset...")
    heart_df = generate_heart_data(2000)
    heart_features = ['age', 'sex', 'chest_pain', 'resting_bp', 'cholesterol', 'fasting_bs', 'max_hr', 'exercise_angina']
    X_heart = heart_df[heart_features].values
    y_heart = heart_df['risk_level'].values
    heart_acc = train_and_save_model(X_heart, y_heart, 'heart', heart_features)
    
    print(f"\n{'='*50}")
    print("🎉 All models trained successfully!")
    print(f"   Diabetes Model Accuracy: {diabetes_acc:.2%}")
    print(f"   Heart Disease Model Accuracy: {heart_acc:.2%}")
    print(f"{'='*50}")
