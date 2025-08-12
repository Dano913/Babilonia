<?php
    include_once(__DIR__ . '/../../models/favsModel.php');
    include_once(__DIR__ . '/../../config/config.php');
    include_once(__DIR__ . '/../../config/sesion.php');

    if (!isset($id_sesion)) {
        echo "<div class='alert alert-warning'>Debes iniciar sesión para ver tus favoritos.</div>";
        exit;
    }

    $usuario_id = intval($id_sesion);

    try {
        // Obtener favoritos del usuario con información de las obras
        $stmt = $pdo->prepare("
        SELECT 
            f.id as fav_id,
            f.fecha_agregado,
            o.id as obra_id,
            o.titulo,
            o.autor,
            o.archivo,
            o.anio,
            o.tematica,
            o.sinopsis,
            o.id_genero,
            g.genero as nombre_genero
        FROM tb_favs f
        INNER JOIN tb_libros o ON f.libro_id = o.id
        LEFT JOIN tb_generos g ON o.id_genero = g.id
        WHERE f.usuario_id = ?
        ORDER BY f.fecha_agregado DESC
    ");

    $stmt->execute([$usuario_id]);
    $favoritos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
     $stmt2 = $pdo->prepare("
    SELECT 
            l.id as lectura_id,
            l.estado,
            o.id as obra_id,
            o.titulo,
            o.autor,
            o.anio,
            o.tematica,
            o.archivo,          -- Añadido aquí
            g.genero as nombre_genero
        FROM tb_lecturas l
        INNER JOIN tb_libros o ON l.libro_id = o.id
        LEFT JOIN tb_generos g ON o.id_genero = g.id
        WHERE l.usuario_id = ?
    ");

    $stmt2->execute([$usuario_id]);
    $lecturas = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    } catch (Exception $e) {
        echo "<div class='alert alert-danger'>Error al obtener datos: " . htmlspecialchars($e->getMessage()) . "</div>";
        exit;
    }

    $lecturas_por_estado = [];
    foreach ($lecturas as $lectura) {
        $estado = $lectura['estado'] ?? 'sin_estado';
        if (!isset($lecturas_por_estado[$estado])) {
            $lecturas_por_estado[$estado] = [];
        }
        $lecturas_por_estado[$estado][] = $lectura;
    }

    $orden_estados = ['en_proceso', 'por_leer', 'leido'];

    // Crear nuevo array ordenado
    $lecturas_ordenadas = [];
    foreach ($orden_estados as $estado) {
        if (isset($lecturas_por_estado[$estado])) {
            $lecturas_ordenadas[$estado] = $lecturas_por_estado[$estado];
        }
    }

    // Reemplazar el original por el ordenado
    $lecturas_por_estado = $lecturas_ordenadas;

    $nombre_estados = [
        'por_leer' => 'Libros que me gustaría leer',
        'en_proceso' => 'Libros que estoy leyendo',
        'leido' => 'Libros que he leído',
        'sin_estado' => 'Sin Clasificar'
    ];

    ob_start();
?>

<div class="tabs" style="display: flex; justify-content: center; align-items: center; gap: 20px; margin-bottom: 30px; margin-top: 30px;">
    <div class="tab active" data-tab="favoritos"
        style="background: #23263a; color: #ffe066; padding: 14px 36px; border-radius: 12px 12px 0 0; font-size: 20px; font-weight: 600; cursor: pointer; transition: background 0.2s, color 0.2s, box-shadow 0.2s; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: none; outline: none; border-bottom: 3px solid #ffe066; position: relative; z-index:2;">
        <i class="fa-solid fa-star" style="color: #ffe066; margin-right: 8px;"></i>Mis Favoritos (<?php echo count($favoritos); ?>)
    </div>
    <div class="tab" data-tab="lecturas"
        style="background: #23263a; color: #ffe066; padding: 14px 36px; border-radius: 12px 12px 0 0; font-size: 20px; font-weight: 600; cursor: pointer; transition: background 0.2s, color 0.2s, box-shadow 0.2s; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: none; outline: none; border-bottom: 3px solid transparent; position: relative;">
        <i class="fa-solid fa-book-open" style="color: #66b2ff; margin-right: 8px;"></i>Mis Lecturas (<?php echo count($lecturas); ?>)
    </div>
</div>
    
<div id="favoritos" class="tab-content">
    <?php if (empty($favoritos)): ?>
        <div style="text-align: center; color: rgba(255, 255, 255, 0.7); padding: 60px 20px;">
            <i class="fa-solid fa-heart-crack" style="font-size: 80px; color: #4f5663ff; margin-bottom: 20px;"></i>
            <h3 style="font-size: 24px; margin-bottom: 10px;">No tienes favoritos aún</h3>
            <p style="font-size: 18px; margin-bottom: 30px;">¡Empieza a agregar obras a tus favoritos para verlas aquí!</p>
            <button style="background: #e6c200; color: #222; border: none; padding: 12px 24px; border-radius: 8px; font-size: 16px; cursor: pointer; transition: background 0.3s;"
                    onmouseover="this.style.background='#e6c200'" 
                    onmouseout="this.style.background='#e6c200'"
                    onclick="window.location.href='<?php echo $URL; ?>/app/views/contenido/index.php'">
                <i class="fa-solid fa-book"></i> Explorar Obras
            </button>
        </div>
    <?php else: ?>
                
        <!-- Grid de favoritos -->
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 30px; width: 100%;">
            <?php foreach ($favoritos as $fav): ?>
                <div style="position: relative; height: 400px; background: #000; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.3);">
                    
                    <!-- Imagen de fondo -->
                    <?php if (!empty($fav['archivo'])): ?>
                        <img src="<?php echo $URL . '/app/public/images/portada/' . strtolower($fav['nombre_genero'] ?? 'desconocido') . '/' . $fav['archivo'] . '.jpeg?v=' . time(); ?>" 
                            alt="<?php echo htmlspecialchars($fav['titulo']); ?>"
                            style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; z-index: 0;">
                    <?php else: ?>
                        <div style="position: absolute; inset: 0; background: #4f5663ff; display: flex; align-items: center; justify-content: center; z-index: 0;">
                            <i class="fa-solid fa-book" style="font-size: 50px; color: rgba(255, 255, 255, 0.3);"></i>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Botón de quitar favorito -->
                    <button
                        style="position: absolute; top: 10px; right: 10px; background: rgba(244, 67, 54, 0.8); border: none; color: white; width: 35px; height: 35px; border-radius: 50%; cursor: pointer; transition: background 0.3s; z-index: 2;"
                        onmouseover="this.style.background='rgba(244, 67, 54, 1)'"
                        onmouseout="this.style.background='rgba(244, 67, 54, 0.8)'"
                        onclick="quitarFavorito(<?php echo $fav['obra_id']; ?>, '<?php echo addslashes($fav['titulo']); ?>')"
                    >
                        <i class="fa-solid fa-heart-crack"></i>
                    </button>
                    
                    <!-- Contenido -->
                    <div style="position: absolute; bottom: 0; left: 0; right: 0; padding: 20px; background: rgba(0, 0, 0, 0.7); z-index: 1;">
                        <h3 style="font-size: 18px; color: rgba(255, 255, 255, 0.9); margin: 0 0 10px 0;">
                            <?php echo htmlspecialchars($fav['titulo']); ?>
                        </h3>

                        <div style="display: flex; flex-direction: column; gap: 5px; font-size: 13px; color: rgba(255, 255, 255, 0.8);">
                            <div><i class="fa-solid fa-user" style="width: 14px;"></i> <?php echo htmlspecialchars($fav['autor']); ?></div>
                            <?php if (!empty($fav['anio'])): ?>
                                <div><i class="fa-solid fa-calendar" style="width: 14px;"></i> <?php echo htmlspecialchars($fav['anio']); ?></div>
                            <?php endif; ?>
                            <?php if (!empty($fav['tematica'])): ?>
                                <div><i class="fa-solid fa-tag" style="width: 14px;"></i> <?php echo htmlspecialchars($fav['tematica']); ?></div>
                            <?php endif; ?>
                            <div><i class="fa-solid fa-layer-group" style="width: 14px;"></i> <?php echo htmlspecialchars($fav['nombre_genero'] ?? 'Sin género'); ?></div>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 10px;">
                            <small style="color: rgba(255, 255, 255, 0.6); font-size: 11px;">
                                <i class="fa-solid fa-heart" style="color: #ffe066;"></i> <?php echo date('d/m/Y', strtotime($fav['fecha_agregado'])); ?>
                            </small>
                            <button style="background: #ffe066; color: #222; border: none; padding: 5px 10px; border-radius: 6px; font-size: 12px; cursor: pointer; transition: background 0.3s;"
                                    onmouseover="this.style.background='#e6c200'" 
                                    onmouseout="this.style.background='#ffe066'"
                                    onclick="window.location.href='<?php echo $URL . '/app/views/contenido/obra.php?id=' . $fav['obra_id']; ?>'">
                                <i class="fa-solid fa-eye"></i> Ver
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <!-- Estadísticas -->
        <div style="width: 100%; background: #2a2d3a; border-radius: 15px; padding: 30px; margin-top: 40px;">
            <h3 style="font-size: 24px; color: rgba(255, 255, 255, 0.9); margin: 0 0 20px 0; text-align: center;">
                <i class="fa-solid fa-chart-bar" style="margin-right: 10px;"></i>
                Estadísticas de Favoritos
            </h3>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                <div style="text-align: center; padding: 20px; background: #3a3d4a; border-radius: 10px;">
                    <h4 style="font-size: 32px; color: #ffe066; margin: 0 0 5px 0;"><?php echo count($favoritos); ?></h4>
                    <p style="color: rgba(255, 255, 255, 0.7); margin: 0; font-size: 16px;">Total de Favoritos</p>
                </div>
                
                <div style="text-align: center; padding: 20px; background: #3a3d4a; border-radius: 10px;">
                    <?php 
                    $tematicas = array_count_values(array_filter(array_column($favoritos, 'tematica')));
                    $tematica_favorita = !empty($tematicas) ? array_key_first($tematicas) : 'N/A';
                    ?>
                    <h4 style="font-size: 18px; color: #66b2ff; margin: 0 0 5px 0;"><?php echo htmlspecialchars($tematica_favorita); ?></h4>
                    <p style="color: rgba(255, 255, 255, 0.7); margin: 0; font-size: 16px;">Temática Favorita</p>
                </div>
                
                <div style="text-align: center; padding: 20px; background: #3a3d4a; border-radius: 10px;">
                    <?php 
                    $primer_favorito = !empty($favoritos) ? end($favoritos) : null;
                    $fecha_primer = $primer_favorito ? date('d/m/Y', strtotime($primer_favorito['fecha_agregado'])) : 'N/A';
                    ?>
                    <h4 style="font-size: 16px; color: #7CFC00; margin: 0 0 5px 0;"><?php echo $fecha_primer; ?></h4>
                    <p style="color: rgba(255, 255, 255, 0.7); margin: 0; font-size: 16px;">Primer Favorito</p>
                </div>
                
                <div style="text-align: center; padding: 20px; background: #3a3d4a; border-radius: 10px;">
                    <?php 
                    $ultimo_favorito = !empty($favoritos) ? $favoritos[0] : null;
                    $fecha_ultimo = $ultimo_favorito ? date('d/m/Y', strtotime($ultimo_favorito['fecha_agregado'])) : 'N/A';
                    ?>
                    <h4 style="font-size: 16px; color: #ff7b7b; margin: 0 0 5px 0;"><?php echo $fecha_ultimo; ?></h4>
                    <p style="color: rgba(255, 255, 255, 0.7); margin: 0; font-size: 16px;">Último Favorito</p>
                </div>
            </div>
        </div>
        
    <?php endif; ?>
</div>

<div id="lecturas" class="tab-content" style="width: 100%; display: block; padding: 10px 0 40px 0;"> 

    <?php if (empty($lecturas_por_estado)): ?>
        <div style="text-align: center; color: rgba(255, 255, 255, 0.7); padding: 60px 20px;">
            <i class="fa-solid fa-book-reader" style="font-size: 80px; color: #4f5663ff; margin-bottom: 20px;"></i>
            <h3 style="font-size: 24px; margin-bottom: 10px;">No tienes lecturas aún</h3>
            <p style="font-size: 18px; margin-bottom: 30px;">¡Comienza a leer obras para verlas aquí!</p>
            <button 
                style="background: #66b2ff; color: #222; border: none; padding: 12px 24px; border-radius: 8px; font-size: 16px; cursor: pointer; transition: background 0.3s;"
                onmouseover="this.style.background='#4a90e2'" 
                onmouseout="this.style.background='#66b2ff'"
                onclick="window.location.href='<?php echo $URL; ?>/app/views/contenido/index.php'">
                <i class="fa-solid fa-book-open"></i> Explorar Obras
            </button>
        </div>
    <?php else: ?>
        <?php foreach ($lecturas_por_estado as $estado => $lecturas_estado): ?>
            <h2 style="color: #66b2ff; margin-bottom: 15px;">
                <?php echo htmlspecialchars($nombre_estados[$estado] ?? ucfirst(str_replace('_', ' ', $estado))); ?>
            </h2>

            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 30px; width: 100%; margin-bottom: 40px;">
                <?php foreach ($lecturas_estado as $lect): ?>
                    <div style="position: relative; height: 400px; background: #000; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.3); color: rgba(255,255,255,0.9);">
                    

                        <?php if (!empty($lect['archivo'])): ?>
                            <img src="<?php echo $URL . '/app/public/images/portada/' . strtolower($lect['nombre_genero'] ?? 'desconocido') . '/' . $lect['archivo'] . '.jpeg?v=' . time(); ?>" 
                                alt="<?php echo htmlspecialchars($lect['titulo']); ?>" 
                                style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; z-index: 0;">
                        <?php else: ?>
                            <div style="position: absolute; inset: 0; background: #4f5663ff; display: flex; align-items: center; justify-content: center; z-index: 0; color: rgba(255,255,255,0.3); font-size: 50px;">
                                <i class="fa-solid fa-book"></i>
                            </div>
                        <?php endif; ?>


                        <div style="position: absolute; bottom: 0; left: 0; right: 0; padding: 20px; background: rgba(0,0,0,0.7); z-index: 1;">
                            <h3 style="font-size: 18px; margin: 0 0 10px 0;"><?php echo htmlspecialchars($lect['titulo']); ?></h3>

                            <div style="display: flex; flex-direction: column; gap: 5px; font-size: 13px; color: rgba(255,255,255,0.8);">
                                <div><i class="fa-solid fa-user" style="width: 14px;"></i> <?php echo htmlspecialchars($lect['autor']); ?></div>
                                <?php if (!empty($lect['anio'])): ?>
                                    <div><i class="fa-solid fa-calendar" style="width: 14px;"></i> <?php echo htmlspecialchars($lect['anio']); ?></div>
                                <?php endif; ?>
                                <?php if (!empty($lect['tematica'])): ?>
                                    <div><i class="fa-solid fa-tag" style="width: 14px;"></i> <?php echo htmlspecialchars($lect['tematica']); ?></div>
                                <?php endif; ?>
                                <div><i class="fa-solid fa-layer-group" style="width: 14px;"></i> <?php echo htmlspecialchars($lect['nombre_genero'] ?? 'Sin género'); ?></div>
                            </div>

                            <div style="display: flex; justify-content: flex-end; margin-top: 10px;">
                                <button 
                                    style="background: #ffe066; color: #222; border: none; padding: 5px 10px; border-radius: 6px; font-size: 12px; cursor: pointer; transition: background 0.3s;"
                                    onmouseover="this.style.background='#e6c200'" 
                                    onmouseout="this.style.background='#ffe066'"
                                    onclick="window.location.href='<?php echo $URL . '/app/views/contenido/obra.php?id=' . $lect['obra_id']; ?>'">
                                    <i class="fa-solid fa-eye"></i> Ver
                                </button>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>




    
<!-- Modal de confirmación -->
<div id="modalConfirmFavorito" style="display:none; position: fixed; top:0; left:0; width:100vw; height:100vh; background: rgba(0,0,0,0.6); justify-content: center; align-items: center; z-index: 9999;">
    <div style="background: #2a2d3a; padding: 30px; border-radius: 15px; max-width: 400px; color: white; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
        <i class="fa-solid fa-heart-crack" style="font-size: 50px; color: #ff7b7b; margin-bottom: 20px;"></i>
        <p id="modalMensaje" style="margin-bottom: 30px; font-size: 18px; color: rgba(255, 255, 255, 0.9);">¿Quieres quitar este libro de favoritos?</p>
        <div style="display: flex; gap: 15px; justify-content: center;">
            <button id="btnConfirm" style="background: #f44336; border: none; color: white; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-size: 16px; transition: background 0.3s;"
                    onmouseover="this.style.background='#d32f2f'" 
                    onmouseout="this.style.background='#f44336'">
                <i class="fa-solid fa-check"></i> Sí, quitar
            </button>
            <button id="btnCancel" style="background: #4f5663ff; border: none; color: white; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-size: 16px; transition: background 0.3s;"
                    onmouseover="this.style.background='#5a5f6e'" 
                    onmouseout="this.style.background='#4f5663ff'">
                <i class="fa-solid fa-times"></i> Cancelar
            </button>
        </div>
    </div>
</div>

<script>
    window.configFavoritos = {
        usuarioActual: "<?php echo addslashes($usuario_nombre); ?>",
        baseURL: "<?php echo $URL; ?>"
    };
</script>
<script>
    const tabs = document.querySelectorAll('.tab');
    const contents = {
        favoritos: document.getElementById('favoritos'),
        lecturas: document.getElementById('lecturas')
    };

    // Estilos activos e inactivos
    function aplicarEstilo(tab, activo) {
        const tabKey = tab.getAttribute('data-tab');

        // Colores
        const colorActivo = '#66b2ff'; // azul para ambas
        const colorTextoInactivo = '#ffe066';

        tab.style.background = '#23263a';
        tab.style.padding = '14px 36px';
        tab.style.borderRadius = '12px 12px 0 0';
        tab.style.fontSize = '20px';
        tab.style.fontWeight = '600';
        tab.style.cursor = 'pointer';
        tab.style.transition = 'background 0.2s, color 0.2s, box-shadow 0.2s';
        tab.style.boxShadow = '0 2px 8px rgba(0,0,0,0.08)';
        tab.style.border = 'none';
        tab.style.outline = 'none';
        tab.style.position = 'relative';
        tab.style.zIndex = activo ? '2' : '1';

        if (activo) {
            tab.style.borderBottom = `3px solid ${colorActivo}`;
            tab.style.color = colorActivo;
        } else {
            tab.style.borderBottom = '3px solid transparent';
            tab.style.color = colorTextoInactivo;
        }

        const icono = tab.querySelector('i');
        if (icono) {
            icono.style.color = activo ? colorActivo : colorTextoInactivo;
        }
    }

    // Inicialización al cargar
    document.addEventListener('DOMContentLoaded', () => {
        tabs.forEach(tab => {
            const isActive = tab.classList.contains('active');
            const tabKey = tab.getAttribute('data-tab');
            aplicarEstilo(tab, isActive);
            contents[tabKey].style.display = isActive ? 'block' : 'none';
        });
    });

    // Evento de clic en pestañas
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => {
                t.classList.remove('active');
                aplicarEstilo(t, false);
            });
            tab.classList.add('active');
            aplicarEstilo(tab, true);

            Object.keys(contents).forEach(key => {
                contents[key].style.display = 'none';
            });
            const selected = tab.getAttribute('data-tab');
            contents[selected].style.display = 'block';
        });
    });
</script>


<script src="<?php echo $URL; ?>/app/public/js/favoritos.js?v=<?php echo time(); ?>"></script>


    
    <?php
    $content = ob_get_clean();
    include '../layouts/layout.php';
?>