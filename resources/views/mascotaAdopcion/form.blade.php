<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Adopción</title>
    
    <style>
        
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap');

        
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f4f9;
            color: #333;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            box-sizing: border-box;
        }

        
        .form-container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

       
        h1 {
            text-align: center;
            color: #ff6f61;
            margin-bottom: 20px;
            font-weight: 700;
        }

        
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

       
        label {
            font-weight: 700;
            color: #555;
            margin-bottom: 5px;
        }

       
        input[type="text"],
        input[type="number"],
        input[type="tel"],
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
            transition: border-color 0.3s, box-shadow 0.3s;
            background-color: #f9f9f9;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="tel"]:focus,
        textarea:focus,
        select:focus {
            border-color: #ff6f61;
            box-shadow: 0 0 5px rgba(255, 111, 97, 0.5);
            outline: none;
        }

       
        textarea {
            resize: vertical;
            min-height: 100px;
        }

       
        button[type="submit"] {
            background-color: #ff6f61;
            color: #fff;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
            margin-top: 10px;
        }

        button[type="submit"]:hover {
            background-color: #e65c50;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Formulario de Adopción para {{ $mascota->nombre }}</h1>

        <form action="{{ route('solicitudes.store',  $mascota->ID_mascota_adop) }}" method="POST">
            @csrf
            <input type="hidden" name="mascota_id" value="{{ $mascota->ID_mascota_adop }}">

            <label for="motivo">Motivo de Adopción:</label>
            <textarea name="motivo" id="motivo" required></textarea>

            <label for="nombre">Nombre completo:</label>
            <input type="text" name="Nombre" id="nombre" required>

            <label for="dui">DUI:</label>
            <input type="text" name="DUI" id="dui" required>

            <label for="edad">Edad:</label>
            <input type="number" name="edad" id="edad" min="18" max="80" required>

            <label for="telefono">Teléfono:</label>
            <input type="tel" name="telefono" id="telefono" required>

            <label for="direccion">Dirección:</label>
            <input type="text" name="direccion" id="direccion" required>

            <label for="tipo_casa">Casa propia o Alquilada:</label>
            <select name="tipo_casa" id="tipo_casa" required>
                <option value="Casa propia">Casa Propia</option>
                <option value="Casa Alquilada">Casa Alquilada</option>
            </select>

            <label for="personas_casa">¿Cuántas personas viven con usted?:</label>
            <input type="number" name="personas_casa" id="personas_casa" required>

            <label for="personas_enteradas">¿Están enteradas y de acuerdo con su interés por adoptar?:</label>
            <select name="personas_enteradas" id="personas_enteradas" required>
                <option value="Si">Sí</option>
                <option value="No">No</option>
            </select>

            <label for="mascotas_casa">¿Tiene mascotas?:</label>
            <select name="mascotas_casa" id="mascotas_casa" required>
                <option value="Si tengo">Sí</option>
                <option value="No tengo">No</option>
            </select>

            <label for="visitas">¿Está de acuerdo a que se hagan visitas mensuales a su casa?:</label>
            <select name="visitas" id="visitas" required>
                <option value="Estoy de acuerdo">Sí</option>
                <option value="No estoy de acuerdo">No</option>
            </select>

            <button type="submit">Enviar Solicitud</button>
        </form>
    </div>
</body>
</html>