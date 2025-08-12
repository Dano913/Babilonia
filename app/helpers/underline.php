<?php
    function destacarTitulosYAutores(string $texto, array $titulos, array $autores): string {
        foreach ($titulos as $titulo) {
            $tituloEscapado = preg_quote($titulo, '/');
            $reemplazado = false;
            $texto = preg_replace_callback('/\b' . $tituloEscapado . '\b/ui', function ($coincidencia) use (&$reemplazado) {
                if (!$reemplazado) {
                    $reemplazado = true;
                    return '<u style="text-decoration-color: #e91e63; text-decoration-thickness: 4px; background: rgba(233, 30, 99, 0.1); padding: 2px 4px; border-radius: 3px; font-weight: 600;">' . $coincidencia[0] . '</u>';
                }
                return $coincidencia[0];
            }, $texto);
        }

        foreach ($autores as $autor) {
            $autorEscapado = preg_quote($autor, '/');
            $reemplazado = false;
            $texto = preg_replace_callback('/\b' . $autorEscapado . '\b/ui', function ($coincidencia) use (&$reemplazado) {
                if (!$reemplazado) {
                    $reemplazado = true;
                    return '<u style="text-decoration-color: #3f51b5; text-decoration-thickness: 3px; background: rgba(63, 81, 181, 0.1); padding: 2px 4px; border-radius: 3px; font-weight: 600;">' . $coincidencia[0] . '</u>';
                }
                return $coincidencia[0];
            }, $texto);
        }

        return $texto;
    }
?>