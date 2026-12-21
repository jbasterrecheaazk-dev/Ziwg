<?php
require '../controllers/CAdibidea.php';
CAdibidea::DatuakOsatu();
?>
<!DOCTYPE html>
<html lang="eu">

<head>
    <meta charset="UTF-8">
    <title>Diru-ekarpena erregistratu</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f4f6f9;
        }

        .form-card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            max-width: 500px;
            margin: auto;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input,
        select {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }

        button {
            background: #27ae60;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
        }

        a.btn-cancel {
            text-decoration: none;
            color: #555;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="form-card">
<!--require("../controllers/CAdibidea.php");-->
        <h2>Funtsari egindako ekarpena erregistratu</h2>
        <form action="<?php CAdibidea::Gehitu()?>" method="POST">
            <div class="form-group">
                <label for="id_litigio">Hautatu ekarpenaren xede den auzia:</label>
                <select id="id_litigio" name="id_litigio" required>
                    <option value="">-- Hautatu auzi bat --</option>
                    <option value="3"></option>
                    <option value="2"></option>
                    <option value="1"></option>
                </select>
            </div>
            <div class="form-group">
                <label for="nombre_donante">Emailearen / erakundearen izena:</label>
                <input type="text" id="nombre_donante" name="nombre_donante" required>
            </div>
            <div class="form-group">
                <label for="email_donante">Helbide elektronikoa (aukerakoa):</label>
                <input type="email" id="email_donante" name="email_donante">
            </div>
            <div class="form-group">
                <label for="monto_aportado">Ekarpenaren zenbatekoa (€):</label>
                <input type="number" step="0.01" id="monto_aportado" name="monto_aportado" required>
            </div>
            <button type="submit">Ekarpena egin</button>
            <a href="" class="btn-cancel">Utzi</a>
        </form>
    </div>
</body>
</html>