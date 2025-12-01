@extends('layouts.navigation')

@section('title', 'Preguntas Frecuentes')

@section('content')
<style>
.hidden.sm\:flex-1.sm\:flex.sm\:items-center.sm\:justify-between { display: none !important; }

/* --- ESTILO SUAVE Y DELICADO --- */
.faq-container {
    max-width: 800px;
    margin: auto;
    padding: 20px;
}

.faq-title {
    font-size: 2.2rem;
    font-weight: 700;
    color: #4c3752; 
    text-align: center;
    margin-bottom: 25px;
}

.faq-search {
    width: 100%;
    padding: 12px 15px;
    border-radius: 12px;
    border: none;
    background: #f3e9f7;
    outline: none;
    transition: 0.2s ease-in-out;
}

.faq-search:focus {
    box-shadow: 0 0 8px #cd4daa57;
}

/* CATEGORÍAS */
.faq-category-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: #5e4866;
    margin: 25px 0 10px;
}

/* CAJAS DE PREGUNTAS */
.faq-card {
    background: #ffffff;
    border-radius: 14px;
    padding: 0;
    overflow: hidden;
    box-shadow: 0px 2px 6px rgba(0,0,0,0.08);
    transition: 0.2s ease;
}

.faq-card:hover {
    transform: translateY(-2px);
    box-shadow: 0px 4px 10px rgba(0,0,0,0.12);
}

/* PREGUNTA */
.faq-question {
    width: 100%;
    text-align: left;
    padding: 15px 18px;
    background: #f7f2fb;
    border: none;
    font-size: 1rem;
    font-weight: 500;
    color: #4d3a54;
    cursor: pointer;
}

/* RESPUESTA */
.faq-answer {
    padding: 15px 18px;
    background: #fff;
    font-size: 0.95rem;
    color: #4a4a4a;
}

/* Transición suave */
.faq-answer {
    transition: 0.25s ease;
}
</style>

<div class="faq-container">

    <h1 class="faq-title">Preguntas Frecuentes (FAQ)</h1>

    <!-- BUSCADOR -->
    <input 
        type="text"
        id="faqSearch"
        placeholder="Buscar palabras clave…"
        class="faq-search mb-6"
        onkeyup="searchFAQ()"
    >

    <!-- CATEGORÍAS -->
    <div class="space-y-10">

        <!-- ADOPCIÓN -->
        <div>
            <h2 class="faq-category-title">Adopción</h2>

            <div class="space-y-3">

                <div class="faq-card">
                    <button class="faq-question">¿Cómo puedo adoptar una mascota?</button>
                    <div class="faq-answer hidden">
                        Debes registrarte, buscar una mascota disponible y solicitar una cita. 
                        El refugio confirmará tu solicitud.
                    </div>
                </div>

                <div class="faq-card">
                    <button class="faq-question">¿Qué requisitos necesito para adoptar?</button>
                    <div class="faq-answer hidden">
                        Ser mayor de edad, presentar DUI y contar con espacio adecuado para la mascota.
                    </div>
                </div>

            </div>
        </div>

        <!-- REFUGIOS -->
        <div>
            <h2 class="faq-category-title">Refugios y Clínicas</h2>

            <div class="space-y-3">

                <div class="faq-card">
                    <button class="faq-question">¿Cómo ver refugios cerca de mi ubicación?</button>
                    <div class="faq-answer hidden">
                        En la página del mapa puedes activar el GPS o ingresar tu dirección manualmente.
                    </div>
                </div>

                <div class="faq-card">
                    <button class="faq-question">¿Los refugios ofrecen esterilización?</button>
                    <div class="faq-answer hidden">
                        Algunos sí. Al seleccionar un refugio en el mapa podrás ver sus servicios.
                    </div>
                </div>

            </div>
        </div>

        <!-- USUARIOS -->
        <div>
            <h2 class="faq-category-title">Usuarios</h2>

            <div class="space-y-3">

                <div class="faq-card">
                    <button class="faq-question">¿Cómo creo una cuenta?</button>
                    <div class="faq-answer hidden">
                        Ve al menú superior y selecciona "Registrarse". Luego completa los datos.
                    </div>
                </div>

                <div class="faq-card">
                    <button class="faq-question">Olvidé mi contraseña, ¿qué hago?</button>
                    <div class="faq-answer hidden">
                        En la pantalla de inicio de sesión haz clic en “¿Olvidaste tu contraseña?” 
                        para recibir un enlace de recuperación.
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<script>
// ABRIR/CERRAR
document.querySelectorAll(".faq-question").forEach(btn => {
    btn.addEventListener("click", () => {
        const answer = btn.nextElementSibling;
        answer.classList.toggle("hidden");
    });
});

// BUSCADOR
function searchFAQ() {
    let q = document.getElementById("faqSearch").value.toLowerCase();
    const items = document.querySelectorAll(".faq-card");

    items.forEach(card => {
        let text = card.innerText.toLowerCase();
        card.style.display = text.includes(q) ? "block" : "none";
    });
}
</script>

@endsection
