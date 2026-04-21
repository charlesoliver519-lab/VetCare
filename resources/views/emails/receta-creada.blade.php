<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; color: #333; padding: 20px; }
        .header { background: #16a34a; color: white; padding: 16px 24px; border-radius: 8px 8px 0 0; }
        .body { background: #f9fafb; padding: 24px; border: 1px solid #e5e7eb; border-radius: 0 0 8px 8px; }
        .seccion { margin-bottom: 20px; }
        .seccion h3 { color: #16a34a; margin-bottom: 6px; }
        .footer { margin-top: 24px; font-size: 12px; color: #9ca3af; }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin:0">VetCare — Nueva Receta para tu Mascota</h2>
    </div>
    <div class="body">
        <p>Hola <strong>{{ $receta->consulta->mascota->dueno->name }}</strong>,</p>
        <p>El veterinario <strong>{{ $receta->consulta->veterinario->user->name }}</strong>
           ha creado una receta para <strong>{{ $receta->consulta->mascota->nombre }}</strong>:</p>

        <div class="seccion">
            <h3>Medicamentos</h3>
            <p>{{ $receta->medicamentos }}</p>
        </div>

        <div class="seccion">
            <h3>Instrucciones</h3>
            <p>{{ $receta->instrucciones }}</p>
        </div>

        <div class="seccion">
            <h3>Fecha</h3>
            <p>{{ $receta->fecha }}</p>
        </div>

        <p>Puedes ver el detalle completo en tu panel de VetCare.</p>

        <div class="footer">
            Este correo fue generado automáticamente por VetCare. No respondas a este mensaje.
        </div>
    </div>
</body>
</html>