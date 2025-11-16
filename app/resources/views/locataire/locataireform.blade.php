<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire Locataire</title>
    </head>
<body>
    <div class="form-container">
       <form method="POST" action="/locataires">
            @csrf

            <!-- SECTION INFORMATIONS PERSONNELLES -->
            <div class="section-title">Informations Personnelles</div>

            <div class="form-row">
                <div class="form-group">
                    <label for="nom">Nom *</label>
                    <input type="text" id="nom" name="nom" required>
                </div>
                <div class="form-group">
                    <label for="prenom">Prénom *</label>
                    <input type="text" id="prenom" name="prenom" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="telephone">Téléphone *</label>
                    <input type="tel" id="telephone" name="telephone" required>
                </div>
            </div>

            <div class="form-row full">
                <div class="form-group">
                    <label for="adresse">Adresse *</label>
                    <textarea id="adresse" name="adresse" required></textarea>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="nationalite">Nationalité *</label>
                    <input type="text" id="nationalite" name="nationalite" required>
                </div>
                <div class="form-group">
                    <label for="profession">Profession *</label>
                    <input type="text" id="profession" name="profession" required>
                </div>
            </div>

            <!-- SECTION DOCUMENTS -->
            <div class="section-title">Documents d'Identification</div>

            <div class="form-row">
                <div class="form-group">
                    <label for="numero_piece">Numéro CIN/Passeport *</label>
                    <input type="text" id="numero_piece" name="numero_piece" required>
                </div>
                <div class="form-group">
                    <label for="date_delivrance">Date de Délivrance *</label>
                    <input type="date" id="date_delivrance" name="date_delivrance" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="date_expiration">Date d'Expiration *</label>
                    <input type="date" id="date_expiration" name="date_expiration" required>
                </div>
                <div class="form-group">
                    <label for="revenu_mensuel">Revenu Mensuel *</label>
                    <input type="number" id="revenu_mensuel" name="revenu_mensuel" step="0.01" required>
                </div>
            </div>

            <!-- SECTION GARANT -->
            <div class="section-title">Informations du Garant</div>

            <div class="form-row">
                <div class="form-group">
                    <label for="garant_nom">Nom du Garant *</label>
                    <input type="text" id="garant_nom" name="garant_nom" required>
                </div>
                <div class="form-group">
                    <label for="garant_prenom">Prénom du Garant *</label>
                    <input type="text" id="garant_prenom" name="garant_prenom" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="garant_telephone">Téléphone Garant *</label>
                    <input type="tel" id="garant_telephone" name="garant_telephone" required>
                </div>
            </div>

            <div class="form-row full">
                <div class="form-group">
                    <label for="garant_adresse">Adresse du Garant *</label>
                    <textarea id="garant_adresse" name="garant_adresse" required></textarea>
                </div>
            </div>

            <!-- BOUTONS -->
            <div class="button-group">
                <button type="submit" class="btn-submit">Soumettre</button>
                <button type="reset" class="btn-reset">Réinitialiser</button>
            </div>
        </form>
    </div>
</body>
</html>





    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #ffffffff 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .form-container {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 40px;
            width: 100%;
            max-width: 800px;
        }

        .form-title {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
            font-weight: bold;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-row.full {
            grid-template-columns: 1fr;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="number"],
        input[type="date"],
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="tel"]:focus,
        input[type="number"]:focus,
        input[type="date"]:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(216, 218, 226, 0.3);
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        .section-title {
            background-color: #667eea;
            color: white;
            padding: 12px;
            border-radius: 5px;
            margin-top: 30px;
            margin-bottom: 20px;
            font-weight: bold;
            font-size: 16px;
        }

        .section-title:first-of-type {
            margin-top: 0;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
            justify-content: center;
        }

        button {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-submit {
            background-color: #667eea;
            color: white;
        }

        .btn-submit:hover {
            background-color: #5568d3;
        }

        .btn-reset {
            background-color: #e0e0e0;
            color: #333;
        }

        .btn-reset:hover {
            background-color: #d0d0d0;
        }

        @media (max-width: 600px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .form-container {
                padding: 20px;
            }

            .form-title {
                font-size: 22px;
            }
        }
    </style>
<