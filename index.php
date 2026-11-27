¿
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Paquete turístico</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="contenido">
        <h1>Agencia de viajes</h1>
        <h2>Personaliza tu paquete turístico</h2>

        <form action="resultado.php" method="POST">

            <h3>Datos del cliente</h3>

            <label>Nombre:</label>
            <input type="text" name="nombre" required>

            <label>Correo electrónico:</label>
            <input type="email" name="correo" required>

            <h3>Destinos turísticos</h3>
            <p>Selecciona los destinos que deseas visitar:</p>

            <select name="destinos[]" multiple size="7">
                <option value="Cancún">Cancún - $5000</option>
                <option value="Puerto Vallarta">Puerto Vallarta - $4000</option>
                <option value="Acapulco">Acapulco - $3500</option>
                <option value="Los Cabos">Los Cabos - $6000</option>
                <option value="Mazatlán">Mazatlán - $3500</option>
                <option value="Huatulco">Huatulco - $4000</option>
                <option value="Puerto Escondido">Puerto Escondido - $3000</option>
            </select>

            <h3>Actividades</h3>
            <p>Selecciona las actividades que deseas realizar:</p>

            <div class="opciones">
                <label><input type="checkbox" name="actividades[]" value="Buceo"> Buceo - $800</label>
                <label><input type="checkbox" name="actividades[]" value="Paseo en lancha"> Paseo en lancha - $500</label>
                <label><input type="checkbox" name="actividades[]" value="Visita a zonas arqueológicas"> Visita a zonas arqueológicas - $600</label>
                <label><input type="checkbox" name="actividades[]" value="Senderismo"> Senderismo - $300</label>
                <label><input type="checkbox" name="actividades[]" value="Pesca deportiva"> Pesca deportiva - $1000</label>
                <label><input type="checkbox" name="actividades[]" value="Recorrido gastronómico"> Recorrido gastronómico - $700</label>
                <label><input type="checkbox" name="actividades[]" value="Visita a museos"> Visita a museos - $250</label>
            </div>

            <h3>Servicios adicionales</h3>
            <p>Selecciona los servicios que necesitas:</p>

            <div class="opciones">
                <label><input type="checkbox" name="servicios[]" value="Transporte al aeropuerto"> Transporte al aeropuerto - $500</label>
                <label><input type="checkbox" name="servicios[]" value="Desayuno incluido"> Desayuno incluido - $400</label>
                <label><input type="checkbox" name="servicios[]" value="Hospedaje de lujo"> Hospedaje de lujo - $2000</label>
                <label><input type="checkbox" name="servicios[]" value="Seguro de viajero"> Seguro de viajero - $300</label>
                <label><input type="checkbox" name="servicios[]" value="Renta de automóvil"> Renta de automóvil - $1000</label>
                <label><input type="checkbox" name="servicios[]" value="Guía turístico"> Guía turístico - $600</label>
            </div>

            <button type="submit">Crear mi paquete</button>

        </form>
    </div>
</body>
</html>
