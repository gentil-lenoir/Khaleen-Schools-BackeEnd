<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Confirmation & Paiement | Khaleen Schools</title>
  <style>
    body {
      font-family: "Poppins", sans-serif;
      background: #f1f5f9;
      margin: 0;
      padding: 2rem;
    }
    .container {
      max-width: 800px;
      margin: 0 auto;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.08);
      padding: 2rem 3rem;
    }
    h2 {
      color: #0f172a;
      margin-bottom: 1rem;
      text-align: center;
    }
    .info {
      background: #f9fafb;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      padding: 1.5rem;
      margin-bottom: 2rem;
    }
    .info p {
      margin: 0.5rem 0;
      color: #334155;
    }
    .key {
      font-family: monospace;
      background: #e2e8f0;
      padding: 5px 10px;
      border-radius: 6px;
    }
    .divider {
      border: none;
      border-top: 1px solid #e2e8f0;
      margin: 2rem 0;
    }
    .payment-section {
      text-align: center;
    }
    .payment-section h3 {
      margin-bottom: 1rem;
      color: #1e293b;
    }
    .pay-options {
      display: flex;
      justify-content: center;
      gap: 1.5rem;
      margin-top: 1.5rem;
    }
    .pay-btn {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      background: #16a34a;
      color: white;
      padding: 0.8rem 1.4rem;
      border-radius: 8px;
      font-weight: 600;
      text-decoration: none;
      border: none;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    .pay-btn:hover {
      background: #15803d;
    }
    .pay-btn.mtn { background: #facc15; color: #000; }
    .pay-btn.mtn:hover { background: #eab308; }
    .pay-btn.airtel { background: #dc2626; }
    .pay-btn.airtel:hover { background: #b91c1c; }
    footer {
      text-align: center;
      margin-top: 2rem;
      color: #64748b;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>✅ Vérification de votre inscription</h2>

    @if(isset($data))
      <div class="info">
        <p><strong>Nom de l’école :</strong> {{ $data->school_name ?? '' }}</p>
        <p><strong>Email :</strong> {{ $data->contact_email ?? '' }}</p>
        <p><strong>Pays :</strong> {{ $data->contact_country ?? '' }}</p>
        <p><strong>Plan choisi :</strong> {{ ucfirst($plan) }}</p>
        <hr>
        <p><strong>Clé publique :</strong> <span class="key">{{ $keys['public_key'] ?? '' }}</span></p>
        <p><strong>Clé secrète :</strong> <span class="key">{{ $keys['secret_key'] ?? '' }}</span></p>
        <p><strong>État du paiement :</strong>
          <span style="color: {{ $payment_state ? 'orange' : 'green' }}">
            {{ $payment_state ? 'Paiement requis' : 'Aucun paiement requis (Starter)' }}
          </span>
        </p>
      </div>
    @endif

    {{-- Section Paiement (seulement si plan ≠ starter) --}}
    @if($plan !== 'starter')
      <hr class="divider">
      <div class="payment-section">
        <h3>Procédez au paiement pour activer votre compte</h3>
        <p>Choisissez votre méthode de paiement locale :</p>

        <div class="pay-options">
<form method="POST">
  @csrf
  <input type="hidden" name="plan" value="{{ $plan }}">
  <input type="hidden" name="public_key" value="{{ $keys['public_key'] ?? '' }}">

  <label for="payment_method">Méthode de paiement :</label><br>
  <select name="payment_method" id="payment_method" required>
    <option value="">-- Choisissez --</option>
    <option value="airtel">Airtel Money</option>
    <option value="mtn">MTN Money</option>
  </select>

  <br><br>
  <button type="submit" class="pay-btn">
    🔐 Procéder au paiement
  </button>
</form>
        </div>
      </div>
    @else
      <div class="payment-section">
        <p>🎉 Votre compte a été activé automatiquement (Plan Starter gratuit).</p>
      </div>
    @endif

    <footer>
      &copy; {{ date('Y') }} Khaleen Schools — Tous droits réservés.
    </footer>
  </div>
</body>
</html>
