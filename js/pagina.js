document.addEventListener("DOMContentLoaded", function() {
    // Manejo del banner de cookies y sus botones de aceptación y rechazo
    const banner = document.getElementById('cookie-banner');
    const btnAceptar = document.getElementById('btn-aceptar-cookies');
    const btnRechazar = document.getElementById('btn-rechazar-cookies');
    // Mostrar el banner si las cookies no han sido aceptadas previamente
    if (banner && !localStorage.getItem('cookies-aceptadas')) {
        banner.style.display = 'block';
    }
    // Manejo del evento de clic en el botón de aceptar cookies
    if (btnAceptar) {
        btnAceptar.addEventListener('click', () => {
            localStorage.setItem('cookies-aceptadas', 'true');
            banner.style.opacity = '0';
            banner.style.transition = 'opacity 0.5s ease';
            setTimeout(() => { banner.style.display = 'none'; }, 500);
        });
    }
    // Manejo del evento de clic en el botón de rechazar cookies
    if (btnRechazar) {
        btnRechazar.addEventListener('click', () => { banner.style.display = 'none'; });
    }
    // Manejo del modal de video y su iframe
    const videoModal = document.getElementById('videoModal');
    const videoIframe = document.getElementById('videoIframe');

    if (videoModal && videoIframe) {
        // Manejo del evento de mostrar el modal de video
        videoModal.addEventListener('show.bs.modal', (event) => {
            const button = event.relatedTarget;
            videoIframe.src = button.getAttribute('data-video-url') + "?autoplay=1";
        });
        // Manejo del evento de ocultar el modal de video
        videoModal.addEventListener('hidden.bs.modal', () => {
            videoIframe.src = "";
        });
    }
    // añadir o quitar favoritos al hacer clic en el botón correspondiente
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.favorito-btn, #btn-favorito');
        
        if (btn) {
            e.preventDefault();
            const animeId = btn.getAttribute('data-id');
            const icon = btn.querySelector('i');
            const textFav = document.getElementById('texto-fav');
            // enviar ID del anime al servidor para marcar o desmarcar como favorito
            fetch('marcar_favorito.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `id_anime=${animeId}`
            })
            // la respuesta del servidor se espera que sea "agregado" o "eliminado"
            .then(response => response.text())
            .then(res => {
                const r = res.trim();
                // si el anime fue agregado a favoritos, se actualiza la interfaz y se recarga la página
                if (r === "agregado") {
                    btn.classList.add('active');
                    if (icon) { icon.classList.replace('far', 'fas'); }

                    const recommendationCard = btn.closest('.recommendation-item'); 
                    if (recommendationCard) {
                        recommendationCard.style.transition = 'all 0.4s ease';
                        recommendationCard.style.opacity = '0';
                        recommendationCard.style.transform = 'scale(0.8)';;
                        
                        setTimeout(() => { 
                            recommendationCard.remove(); 
                            
                           location.reload();
                        }, 400);
                    }
                } 
                // si el anime fue eliminado de favoritos, se actualiza la interfaz y se elimina la tarjeta correspondiente
                else if (r === "eliminado") {
                    btn.classList.remove('active');
                    if (icon) { icon.classList.replace('fas', 'far'); }
                    
                    // Lógica que ya tenías para la página de Favoritos
                    const favCard = document.getElementById(`fav-card-${animeId}`);
                    if (favCard) {
                        favCard.style.opacity = '0';
                        setTimeout(() => { favCard.remove(); }, 500);
                    }
                }
            })
            // Manejo de errores en la solicitud fetch
            .catch(error => console.error('Error:', error));
        }
    });
    // Manejo del envío del formulario de contacto
    $(document).ready(function() {
        $('#form-contacto').on('submit', function(e) {
            e.preventDefault();
            // Deshabilitar el botón de envío y mostrar un spinner
            const btn = $('#btn-enviar-contacto');
            const res = $('#contacto-response');

            btn.prop('disabled', true).html('Enviando... <i class="fas fa-spinner fa-spin ms-2"></i>');

            $.ajax({
                url: 'enviar_contacto.php',
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    if(response.trim() === "ok") {
                        res.html('<div class="alert alert-success">¡Mensaje enviado con éxito! Te responderemos pronto.</div>');
                        $('#form-contacto')[0].reset();
                    } else {
                        res.html('<div class="alert alert-danger">Hubo un error al enviar. Inténtalo de nuevo.</div>');
                    }
                    btn.prop('disabled', false).html('Enviar Mensaje <i class="fas fa-paper-plane ms-2"></i>');
                }
            });
        });
    });
});
// Manejo del botón "Ver más" para mostrar/ocultar temporadas adicionales
$(document).ready(function() {
    $('#verMasTemporadas').on('click', function() {
        const extras = $('.extraSeason');
        if (extras.hasClass('d-none')) {

            extras.removeClass('d-none');
            $(this).text('Ver menos'); 
        } else {
            extras.addClass('d-none');
            $(this).text('Ver más');
        }
    });
});