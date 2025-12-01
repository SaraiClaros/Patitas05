    <style>
    .sidebarsoli {
        position: fixed;
        top: 0;
        left: -450px;
        width: 450px;
        height: 100%;
        background: #ffffff;
        box-shadow: 2px 0 10px rgba(0,0,0,0.2);
        transition: all 0.3s ease-in-out;
        z-index: 9999;
    }

    .sidebarsoli.active {
        left: 0;
    }

    .sidebar-content {
        padding: 20px;
    }

    .close-btn {
        background: transparent;
        border: none;
        font-size: 22px;
        cursor: pointer;
    }
    .solicitud-card {
    width: 90%;
    max-width: 600px;
    margin: 20px auto;
    padding: 20px 30px;
    border-radius: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #fff;
    box-shadow: 0 2px 5px rgba(0,0,0,0.08); 
    transition: box-shadow 0.2s, transform 0.2s;
}

.solicitud-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transform: translateY(-2px);
}

.info p {
    margin: 4px 0;
    font-size: 18px;
    color: #333;
    font-weight: 600;
    line-height: 1.4;
}

.acciones {
    display: flex;
    align-items: center;
}

.btn-ver {
    padding: 6px 12px; 
    border: none;
    border-radius: 12px; 
    background-color: #e491a8;
    color: #fff;
    font-weight: 600;
    font-size: 14px; 
    cursor: pointer;
    transition: background 0.2s, transform 0.2s;
}

.btn-ver:hover {
    background-color: #d8758f; 
    transform: scale(1.05);
}
</style>

<div id="sidebar" class="sidebarsoli">
    <div class="sidebar-content">
        <button id="closeSidebar" class="close-btn">X</button>
        <h1>Solicitudes para {{ $mascota->nombre }}</h1>

        <div id="contenidoSolicitudes">
            @if(empty($solicitudes) || count($solicitudes) === 0)
                <p>No hay solicitudes para esta mascota.</p>
            @else
                @foreach($solicitudes as $solicitud)
                <div class="solicitud-card">
    <div class="info">
        <p>{{ $solicitud->usuario->name }}</p>
        <p>{{ $solicitud->usuario->email }}</p>
        <p></p>
    </div>

    <div class="acciones">
        <a href="{{ route('solicitudes.ver', $solicitud->id) }}" class="btn-ver">
                            Abrir
                        </a>
    </div>
</div>
                    
                    <hr>
                @endforeach
            @endif
        </div>
    </div>
</div> 
@push('scripts')
<script>

    window.onload = function() {
        const btn = document.getElementById("btnVerSolicitudes");
        const sidebar = document.getElementById("sidebar");
        const closeBtn = document.getElementById("closeSidebar");

        if (btn && sidebar && closeBtn) {
            
          
            btn.addEventListener("click", () => {
                sidebar.classList.add("active");
               
                btn.textContent = 'Ocultar Solicitudes'; 
            });

           
            closeBtn.addEventListener("click", () => {
                sidebar.classList.remove("active");
                
                btn.textContent = 'Ver Solicitudes'; 
            });
        }
    };
</script>
@endpush