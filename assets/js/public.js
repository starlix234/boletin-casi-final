(function($){
    $(function(){

        // Botón de descarga HTML
        $(document).on('click', '#nw-descargar-html', function(e){
            e.preventDefault();

            var $btn = $(this);
            $btn.text('Generando...').prop('disabled', true);

            // Tomar el HTML completo del boletín
            var $boletin = $('.newestler-boletin');
            if ( $boletin.length === 0 ) {
                alert('No se encontró el boletín.');
                $btn.text('Descargar HTML').prop('disabled', false);
                return;
            }

            // Armar documento HTML completo con estilos inline
            var estilos = '';
            $('link[rel="stylesheet"]').each(function(){
                var href = $(this).attr('href');
                if ( href ) {
                    estilos += '<link rel="stylesheet" href="' + href + '">';
                }
            });

            var htmlCompleto = '<!DOCTYPE html>\n<html lang="es">\n<head>\n'
                + '<meta charset="UTF-8">\n'
                + '<meta name="viewport" content="width=device-width, initial-scale=1.0">\n'
                + '<title>Boletín Semanal · Contraplano</title>\n'
                + estilos + '\n'
                + '</head>\n<body>\n'
                + $boletin.prop('outerHTML')
                + '\n</body>\n</html>';

            // Crear y descargar el archivo
            var fecha = new Date();
            var nombre = 'boletin-'
                + fecha.getFullYear()
                + '-' + String(fecha.getMonth()+1).padStart(2,'0')
                + '-' + String(fecha.getDate()).padStart(2,'0')
                + '.html';

            var blob = new Blob([htmlCompleto], { type: 'text/html;charset=utf-8;' });
            var url  = URL.createObjectURL(blob);
            var a    = document.createElement('a');
            a.href     = url;
            a.download = nombre;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);

            $btn.text('Descargar HTML').prop('disabled', false);
        });

    });
})(jQuery);
