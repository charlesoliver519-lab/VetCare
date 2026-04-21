<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; color: #333; padding: 20px; }
        .header { background: #2563eb; color: white; padding: 16px 24px; border-radius: 8px 8px 0 0; }
        .body { background: #f9fafb; padding: 24px; border: 1px solid #e5e7eb; border-radius: 0 0 8px 8px; }
        .dato { margin-bottom: 12px; }
        .label { font-weight: bold; color: #555; }
        .footer { margin-top: 24px; font-size: 12px; color: #9ca3af; }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin:0">VetCare — Consulta Confirmada</h2>
    </div>
    <div class="body">
        <p>Hola <strong>{{ $consulta->mascota->dueno->name }}</strong>,</p>
        <p>Tu consulta ha sido registrada exitosamente. Aquí están los detalles:</p>

        <div class="dato">
            <span class="label">Mascota:</span>
            {{ $consulta->mascota->nombre }} ({{ $consulta->mascota->especie }})
        </div>
        <div class="dato">
            <span class="label">Veterinario:</span>
            {{ $consulta->veterinario->user->name }}
        </div>
        <div class="dato">
            <span class="label">Fecha y hora:</span>
            {{ $consulta->fecha_hora }}
        </div>
        <div class="dato">
            <span class="label">Motivo:</span>
            {{ $consulta->motivo }}
        </div>
        <div class="dato">
            <span class="label">Estado:</span>
            {{ ucfirst(str_replace('_', ' ', $consulta->estado)) }}
        </div>

        <p>Te avisaremos cuando el veterinario actualice el estado de tu consulta.</p>

        <div class="footer">
            Este correo fue generado automáticamente por VetCare. No respondas a este mensaje.
        </div>
    </div>
</body>
</html>