<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Multas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-image: url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
        }
        .card-bg {
            background: rgba(0, 0, 0, 0.45);
            color: white;
            backdrop-filter: blur(6px);
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card p-4 shadow-lg mb-4">
                <h3 class="text-center mb-4">Calculadora de Multas</h3>

                <form id="formMultas">
                    <div class="mb-3">
                        <label class="form-label">Cantidad de libros</label>
                        <input type="number" id="libros" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Días de atraso</label>
                        <input type="number" id="dias" class="form-control">
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="mismoDia">
                        <label class="form-check-label" for="mismoDia">¿Se entregó el mismo día?</label>
                    </div>

                    <button type="button" id="btnCalcular" class="btn btn-primary w-100">Calcular</button>
                </form>
            </div>

            <div class="card card-bg p-4 shadow-lg d-none" id="resultado"></div>

        </div>
    </div>
</div>

<!-- IMPORTAMOS EL JS AL FINAL -->
<script src="calculo.js"></script>
</body>
</html>
