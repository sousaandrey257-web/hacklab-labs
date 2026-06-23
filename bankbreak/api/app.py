from flask import Flask, request, jsonify
import jwt
import datetime

app = Flask(__name__)
SECRET = "bankbreak_secret_2024"

# Base de données simulée
USERS = {
    "admin": {"role": "admin", "clearance": 5},
    "john": {"role": "user", "clearance": 1},
}

@app.route("/api/")
def index():
    return jsonify({
        "service": "BankBreak Internal API v1.0",
        "endpoints": [
            "/api/token",
            "/api/accounts",
            "/api/admin/secret"
        ]
    })

@app.route("/api/token", methods=["POST"])
def get_token():
    data = request.get_json()
    username = data.get("username", "")
    if username in USERS:
        token = jwt.encode({
            "user": username,
            "role": USERS[username]["role"],
            "exp": datetime.datetime.utcnow() + datetime.timedelta(hours=1)
        }, SECRET, algorithm="HS256")
        return jsonify({"token": token})
    return jsonify({"error": "Utilisateur inconnu"}), 401

@app.route("/api/accounts")
def accounts():
    token = request.headers.get("Authorization", "").replace("Bearer ", "")
    try:
        # VULNERABLE: algorithme none accepté
        payload = jwt.decode(token, options={"verify_signature": False})
        if payload.get("role") == "admin":
            return jsonify({
                "accounts": [
                    {"id": 1, "owner": "admin", "balance": 999999.99},
                    {"id": 2, "owner": "john", "balance": 1500.00},
                    {"id": 3, "owner": "alice", "balance": 3200.50},
                ]
            })
        return jsonify({"error": "Accès refusé — niveau admin requis"}), 403
    except Exception as e:
        return jsonify({"error": "Token invalide"}), 401

@app.route("/api/admin/secret")
def admin_secret():
    token = request.headers.get("Authorization", "").replace("Bearer ", "")
    try:
        payload = jwt.decode(token, options={"verify_signature": False})
        if payload.get("role") == "admin":
            return jsonify({
                "message": "Accès autorisé !",
                "flag": "FLAG{4p1_jwt_byp4ss_b4nkbr34k_st3p2}",
                "next": "Étape 3 : Accède au serveur SSH sur le port 2222"
            })
        return jsonify({"error": "Accès refusé"}), 403
    except:
        return jsonify({"error": "Token invalide"}), 401

if __name__ == "__main__":
    app.run(host="0.0.0.0", port=8080, debug=False)
