<?php
    include '../../config/config.php';
    include '../../config/sesion.php';
    include '../../controls/GETgenero.php';
    include('../../controls/GETobras.php');
    include('../../controls/GETautores.php');
    ob_start();
?>

<div style="display: flex; justify-content: center; align-items: center;">
    <div style="width: 100%;">
        <section>
            <div class="container" style="position: relative; width: 100%; display: flex; flex-direction: column; align-items: center;">
                <!-- Selector de tipo de búsqueda -->
                <div id="busqueda-control" style="display: flex; justify-content: center; align-items: center; gap: 20px; margin: 20px; width: 100%;">
                    <select id="tipo-busqueda" style="width: 25%; font-size: 16px; border-radius: 4px; padding: 8px; border: 1px solid #000;">
                        <option value="obras">Obras</option>
                        <option value="autores">Autores</option>
                    </select>

                    <!-- Input para buscar obras -->
                    <input 
                        type="text" 
                        id="buscador-obras" 
                        placeholder="Buscar obra por nombre..." 
                        style="flex: 1; font-size: 16px; border-radius: 4px; padding: 8px; border: 1px solid #000;"
                    />

                    <!-- Input para buscar autores (oculto inicialmente) -->
                    <input 
                        type="text" 
                        id="buscador-autores" 
                        placeholder="Buscar autor por nombre..." 
                        style="flex: 1; font-size: 16px; border-radius: 4px; padding: 8px; border: 1px solid #000; display: none;"
                    />
                </div>

                <!-- Contenedor de resultados de obras -->
                <div id="contenedor-obras" style="
                    position: absolute;
                    display: none; 
                    width: 100%;          
                    flex-direction: column;
                    align-items: center;
                    border-radius: 12px; 
                    padding: 10px;
                    z-index: 9999;
                    overflow-y: auto;
                    height: 700px;
                    background-color: rgb(79, 86, 99);
                    margin-top: 80px;
                "></div>

                <!-- Contenedor de resultados de autores -->
                <div id="contenedor-autores" style="
                    position: absolute;
                    display: none; 
                    width: 100%;          
                    flex-direction: column;
                    align-items: center;
                    border-radius: 12px; 
                    padding: 10px;
                    z-index: 9999;
                    overflow-y: auto;
                    height: 700px;
                    background-color: rgb(79, 86, 99);
                    margin-top: 80px;">
                </div>
            </div>
        </section>
        <section class="content" style="height: 200px;">
            <div class="container" style="overflow: hidden; width: 100%; height: 90%; margin: auto; position: relative; border-radius: 20px; padding-left: 50px; padding-right: 50px;">
                <div id="carrusel" style="display: flex; overflow-x: hidden; scroll-behavior: auto; border-radius: 20px; width: 100%; height: 100%;">
                    
                    <?php foreach($generos as $genero): ?>
                        <?php
                            $enlace = "$URL/app/views/contenido/genero.php?id={$genero['id']}";
                        ?>
                        <a href="<?= $enlace ?>" class="slide" style="flex: 0 0 100%; max-width: 30%; margin-right: 10px; margin-left: 10px; position: relative; overflow: hidden; border-radius: 20px; display: flex; justify-content: center; align-items: center; text-decoration: none; color: white;">
                            <img src="<?= $URL ?>/app/public/images/generos/<?= $genero['archivo'] ?>.jpeg?v=<?= time() ?>" style="width: 500px; height: 200px; object-fit: cover; border-radius: 20px;">
                            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: rgba(0,0,0,0.7); color: white; padding: 10px 20px; border-radius: 20px; font-size: 30px; font-weight: bold; text-align: center;">
                                <?= ucfirst($genero['genero']) ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>

                <!-- Botones con IDs correctos para el JavaScript -->
                <button id="scrollLeftBtn" style="position: absolute; top: 50%; left: 5px; transform: translateY(-50%); font-size: 15px; background: rgba(0,0,0,0.7); color: white; border: none; padding: 5px 11px; border-radius: 50px; cursor: pointer; z-index: 10;">❮</button>
                <button id="scrollRightBtn" style="position: absolute; top: 50%; right: 5px; transform: translateY(-50%); font-size: 15px; background: rgba(0,0,0,0.7); color: white; border: none; padding: 5px 11px; border-radius: 50px; cursor: pointer; z-index: 10;">❯</button>
            </div>
        </section>
        
        <div style="text-align: center; margin-top: 20px;">
            <h2 style="font-size: 40px; color: #fff; text-decoration: underline">Sugerencias de la semana</h2>
        </div>
        
        <section style="display: flex; flex-wrap: wrap; justify-content: space-between; gap: 20px; padding: 20px;">
  
            <!-- Tarjeta 1 -->
            <div style="flex: 1 1 30%; min-width: 400px; background: #f0f8ff; border-left: 6px solid #4682b4; padding: 15px 20px; border-radius: 12px;">
                <img src="https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fwww.wordsquality.com.es%2Fwp-content%2Fuploads%2F2019%2F11%2Fliteratura_femenina_640-300x184.jpg&f=1&nofb=1&ipt=145452d2e87f6a249af87558b8173f5350623a0881ed06ea9cb38291c533c3c1" alt="Literatura Japonesa" style="width: 100%; height: 200px; object-fit: cover; object-position: top; border-radius: 8px; margin-bottom: 10px;">
                <h3 style="margin: 0; font-size: 20px;">🗾 Literatura Japonesa</h3>
                <p style="margin: 5px 0 0; color: #333;">
                Minimalismo, melancolía y profundidad. Descubre a <strong>Murakami</strong>, <strong>Kawabata</strong> o <strong>Banana Yoshimoto</strong>.
                </p>
            </div>

            <!-- Tarjeta 2 -->
            <div style="flex: 1 1 30%; min-width: 250px; background: #fff0f5; border-left: 6px solid #c71585; padding: 15px 20px; border-radius: 12px;">
                <img src="https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Ftse2.mm.bing.net%2Fth%2Fid%2FOIP.mmTSDlO8JIF4jVj4Z2M4fAHaEJ%3Fr%3D0%26pid%3DApi&f=1&ipt=c722f51d26381cfff1b2b13efeb0907d7abc325281dc41473e1a79da991d756d&ipo=images" alt="Literatura Japonesa" style="width: 100%; height: 200px; object-fit: cover; object-position: top; border-radius: 8px; margin-bottom: 10px;">
                <h3 style="margin: 0; font-size: 20px;">🌀 Identidad como temática</h3>
                <p style="margin: 5px 0 0; color: #333;">
                ¿Te interesan las historias de <strong>identidad y búsqueda personal</strong>? Prueba libros donde los protagonistas se redescubren a través de viajes, decisiones difíciles o nuevas relaciones.
                </p>
            </div>

            <!-- Tarjeta 3 -->
            <div style="flex: 1 1 30%; min-width: 250px; background: #f5f5dc; border-left: 6px solid #8b4513; padding: 15px 20px; border-radius: 12px;">
                <img src="https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fcdn.goconqr.com%2Fuploads%2Fmedia%2Fimage%2F17646052%2Fdesktop_38b660d3-95fd-48a9-b9dc-7298af9adb01.jpg&f=1&nofb=1&ipt=895aa448209fc060f54dc6c22d8a1e628f6b81a466bae12d254a82007beedef9" alt="Literatura Japonesa" style="width: 100%; height: 200px; object-fit: cover; object-position: center; border-radius: 8px; margin-bottom: 10px;">
                <h3 style="margin: 0; font-size: 20px;">🕰️ Clásicos del Siglo XIX</h3>
                <p style="margin: 5px 0 0; color: #333;">
                Grandes novelas e ideas universales. Lee a <strong>Dostoievski</strong>, <strong>Tolstoi</strong> o <strong>Jane Austen</strong>.
                </p>
            </div>
        </section>
        <section style="display: flex; justify-content: center; gap: 20px; flex-wrap: wrap; margin: 40px auto; margin-top: 100px; padding: 30px;">
            <!-- Libro 1 -->
            <div style="width: 300px; background: #fff3bf; border-radius: 12px; padding: 15px; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                <img src="https://upload.wikimedia.org/wikipedia/commons/4/41/Proust-time.jpg" alt="En busca del tiempo perdido" style="width: 100%; height: 400px; object-fit: cover; border-radius: 8px;">
                <h4 style="margin: 15px 0 5px 0; color: #ad4e00;">En busca del tiempo perdido</h4>
                <p style="margin: 0; font-size: 14px;">Marcel Proust</p>
                <p style="font-size: 13px; color: #7f5e00;">~1.267.000 palabras</p>
            </div>

            <!-- Libro 2 -->
            <div style="width: 300px; background: #fff3bf; border-radius: 12px; padding: 15px; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/7e/Madeleine_de_Scud%C3%A9ry.jpg/330px-Madeleine_de_Scud%C3%A9ry.jpg" alt="Artamène ou le Grand Cyrus" style="width: 100%; height: 400px; object-fit: cover; border-radius: 8px;">
                <h4 style="margin: 15px 0 5px 0; color: #ad4e00;">Artamène ou le Grand Cyrus</h4>
                <p style="margin: 0; font-size: 14px;">Madeleine y Georges de Scudéry</p>
                <p style="font-size: 13px; color: #7f5e00;">~2.100.000 palabras</p>
            </div>

            <!-- Libro 3 -->
            <div style="width: 300px; background: #fff3bf; border-radius: 12px; padding: 15px; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                <img src="https://upload.wikimedia.org/wikipedia/commons/f/ff/Jules_Romains_1930.jpg" alt="Les Hommes de bonne volonté" style="width: 100%; height: 400px; object-fit: cover; border-radius: 8px;">
                <h4 style="margin: 15px 0 5px 0; color: #ad4e00;">Los hombres de buena voluntad</h4>
                <p style="margin: 0; font-size: 14px;">Jules Romains</p>
                <p style="font-size: 13px; color: #7f5e00;">~2.000.000 palabras</p>
            </div>
        </section>
    </div>
</div>

<!-- Scripts ordenados correctamente -->
<script src="<?= $URL ?>/app/public/js/carrusel.js?v=<?= time() ?>"></script>
<script src="<?= $URL ?>/app/public/js/botones-orden.js?v=<?= time() ?>"></script>

<!-- Variables globales para obras -->
<script>
    const obras = <?= json_encode($obras); ?>;
    const autores = <?= json_encode($autores); ?>;
    const baseURL = "<?= $URL ?>";
</script>

<!-- Scripts de búsqueda -->
<script src="<?= $URL ?>/app/public/js/buscador_obras.js?v=<?= time() ?>"></script>
<script src="<?= $URL ?>/app/public/js/buscador_autores.js?v=<?= time() ?>"></script>

<!-- Script principal de control -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        console.log('DOM cargado');
        console.log('Autores disponibles:', autores);
        
        const tipoBusqueda = document.getElementById('tipo-busqueda');
        const buscadorObras = document.getElementById('buscador-obras');
        const buscadorAutores = document.getElementById('buscador-autores');
        const contenedorObras = document.getElementById('contenedor-obras');
        const contenedorAutores = document.getElementById('contenedor-autores');

        // Función para limpiar búsquedas
        function limpiarBusquedas() {
            buscadorObras.value = '';
            buscadorAutores.value = '';
            contenedorObras.style.display = 'none';
            contenedorAutores.style.display = 'none';
            contenedorObras.innerHTML = '';
            contenedorAutores.innerHTML = '';
        }

        // Evento para cambiar tipo de búsqueda
        tipoBusqueda.addEventListener('change', () => {
            const tipo = tipoBusqueda.value;
            console.log('Tipo de búsqueda cambiado a:', tipo);
            
            // Limpiar búsquedas anteriores
            limpiarBusquedas();

            if (tipo === 'obras') {
                buscadorObras.style.display = 'block';
                buscadorAutores.style.display = 'none';
                buscadorObras.focus();
            } else if (tipo === 'autores') {
                buscadorObras.style.display = 'none';
                buscadorAutores.style.display = 'block';
                buscadorAutores.focus();
            }
        });

        // Inicializar con obras por defecto
        buscadorObras.focus();
    });
</script>

<?php
    $content = ob_get_clean();
    include '../layouts/layout.php';
?>