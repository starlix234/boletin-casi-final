<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Newestler_Public {

    private static $instance = null;

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function secciones() {
        return array(
            array( 'label' => 'Puchuncaví',  'slug' => 'puchuncavi',  'limit' => 5 ),
            array( 'label' => 'Quintero',    'slug' => 'quintero',    'limit' => 5 ),
            array( 'label' => 'Zapallar',    'slug' => 'zapallar',    'limit' => 5 ),
            array( 'label' => 'Concón',      'slug' => 'concon',      'limit' => 5 ),
            array( 'label' => 'Reñaca',      'slug' => 'renaca',      'limit' => 3 ),
            array( 'label' => 'Viña del Mar','slug' => 'vina-del-mar','limit' => 2 ),
            array( 'label' => 'Valparaíso',  'slug' => 'valparaiso',  'limit' => 3 ),
            array( 'label' => 'Ambiental',   'slug' => 'ambiental',   'limit' => 4 ),
            array( 'label' => 'IA',          'slug' => 'ia',          'limit' => 4 ),
            array( 'label' => 'Gaming',      'slug' => 'gaming',      'limit' => 4 ),
        );
    }

    private function rango( $start_date = '', $end_date = '' ) {
        if ( empty( $start_date ) || empty( $end_date ) ) {
            if ( function_exists( 'newestler_get_last_week_range' ) ) {
                $range = newestler_get_last_week_range();
                return array( $range['start'], $range['end'] );
            }
            return array(
                date( 'Y-m-d H:i:s', strtotime( '-7 days', current_time( 'timestamp' ) ) ),
                date( 'Y-m-d H:i:s', current_time( 'timestamp' ) ),
            );
        }
        return array(
            $start_date . ' 00:00:00',
            $end_date   . ' 23:59:59',
        );
    }

    public function generar_html( $start_date = '', $end_date = '', $full_html = true ) {

        list( $start, $end ) = $this->rango( $start_date, $end_date );
        $secciones = $this->secciones();
        $included_posts = array(); // Array to track included post IDs

        ob_start();

        if ( $full_html ) {
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Boletín Semanal · Contraplano</title>

<style>

body{
font-family:Arial,sans-serif;
line-height:1.6;
color:#333;
margin:0;
padding:0;
}
.sitio{
    color:white;

}

.container{
max-width:800px;
margin:2rem auto;
padding:0.5rem;
background:#fff;
border-radius:10px;
box-shadow:0 4px 8px rgba(0,0,0,0.1);
}

header{
border-radius:10px;
margin-bottom:1rem;
overflow:hidden;
}

header img{
width:100%;
height:auto;
display:block;
}

article{
margin-bottom:2rem;
padding:1rem;
background:#f5f5f5;
border-radius:10px;
box-shadow:0 4px 8px rgba(0,0,0,0.1);
}

article h2{
margin-top:0;
color:#004d40;
font-size:1.8rem;
}

.image-container{
margin:1rem 0;
border-radius:10px;
overflow:hidden;
}

.image-container img{
width:100%;
height:auto;
display:block;
}

.description-container{
text-align:justify;
margin:1rem 0;
}

.description-container a{
display:inline-block;
margin-top:1rem;
padding:0.5rem 1rem;
color:#fff;
background:#004d40;
font-weight:bold;
text-decoration:none;
border-radius:5px;
}

footer{
text-align:center;
padding:1.5rem;
background:#00362e;
color:#fff;
border-radius:0 0 10px 10px;
margin-top:1rem;
}

.titulo{
color:white;
}

footer img.logo-footer{
width:100px;
margin-top:10px;
}

.icons-container{
margin:1.5rem 0 0.5rem 0;
text-align:center;
}

.icons-container a{
display:inline-block;
margin:0 8px;
}

.icons-container img{
width:40px;
height:40px;
transition:transform 0.3s;
border-radius:5px;
}

.icons-container img:hover{
transform:scale(1.2);
}

</style>

</head>
<body>
<div class="container">

<?php
        } else {
?>

<div class="newestler-boletin">

<?php
        }
?>

<header>
<img src="https://contraplano.cl/wp-content/uploads/2026/02/banner-contraplano-nuevo.png">
</header>

<?php

foreach ( $secciones as $seccion ) :

$query = new WP_Query(array(

'post_type'=>'post',
'post_status'=>'publish',
'posts_per_page'=> -1, // Get all posts in category
'category_name'=>$seccion['slug'],

'date_query'=>array(
array(
'after'=>$start,
'before'=>$end,
'inclusive'=>true
)
),

'orderby'=>'date',
'order'=>'DESC'

));

$posts_to_show = array();

if ( $query->have_posts() ) {

    foreach ( $query->posts as $post ) {

        if ( ! in_array( $post->ID, $included_posts ) ) {

            $posts_to_show[] = $post;

            $included_posts[] = $post->ID;

            if ( count( $posts_to_show ) >= $seccion['limit'] ) {

                break;

            }

        }

    }

}

foreach ( $posts_to_show as $post ) :

    $permalink = get_permalink( $post->ID );

    $titulo    = get_the_title( $post->ID );

    $contenido = get_the_content( null, false, $post->ID );

    $contenido = strip_shortcodes( $contenido );

    $contenido = wp_strip_all_tags( $contenido );

    $excerpt = wp_trim_words( $contenido, 45, '...' );

    $thumb_url = get_the_post_thumbnail_url( $post->ID, 'large' );

    echo '<article>';

    echo '<h2>'.esc_html($titulo).'</h2>';

    if($thumb_url){

    echo '<div class="image-container">';
    echo '<a target="_blank" href="'.esc_url($permalink).'">';
    echo '<img src="'.esc_url($thumb_url).'" alt="Imagen del artículo">';
    echo '</a>';
    echo '</div>';

    }

    echo '<div class="description-container">';
    echo '<p>'.esc_html($excerpt).'</p>';
    echo '<a target="_blank" href="'.esc_url($permalink).'">Continuar leyendo</a>';
    echo '</div>';

    echo '</article>';

endforeach;

endforeach;

?>

   <footer>
        <h3 class="titulo">Visítanos en nuestro sitio web</h3>
        <p>Mantente al tanto de todas las novedades visitando <a  style="color:white;" href="https://www.contraplano.cl">contraplano.cl</a></p>
        <a href="https://www.contraplano.cl" rel="noopener" target="_blank">
            <img class="logo-footer" alt="Logo Contraplano"
                 src="https://contraplano.cl/wp-content/uploads/2026/02/logo-CP-5-1.png" />
        </a>

        <p style="margin-top: 1.5rem;">¡No te pierdas ninguna actualización! Síguenos en nuestras redes sociales
            para estar al tanto de todas las noticias, eventos y contenido exclusivo.</p>

        <div class="icons-container">
            <a href="https://www.facebook.com/periodico.contraplano/" rel="noopener" target="_blank">
                <img alt="Facebook" src="https://mcusercontent.com/7bd6796c3adf05ff4cb6235ff/_thumbs/c8b4512c-fe2f-ae9d-0958-bc0b501b0ba6.png" />
            </a>
            <a href="https://www.instagram.com/contraplano_/" rel="noopener" target="_blank">
                <img alt="Instagram" src="https://mcusercontent.com/7bd6796c3adf05ff4cb6235ff/_thumbs/a3725012-b500-488f-8a7c-584fd5dfda7d.png" />
            </a>
            <a href="https://x.com/ContraplanoTv" rel="noopener" target="_blank">
                <img alt="Twitter" src="https://mcusercontent.com/7bd6796c3adf05ff4cb6235ff/_thumbs/139fc4e8-1675-e39f-18c5-7485c3934fcd.png" />
            </a>
            <a href="https://www.youtube.com/channel/UCcdmoMteApedm_afbbCcFjw" rel="noopener" target="_blank">
                <img alt="YouTube" src="https://mcusercontent.com/7bd6796c3adf05ff4cb6235ff/images/9dfc6426-88b3-c8de-b012-b5f8ca03ffd1.png" />
            </a>
            <a href="https://www.tiktok.com/@contraplano_" rel="noopener" target="_blank">
                <img alt="TikTok" src="https://mcusercontent.com/7bd6796c3adf05ff4cb6235ff/images/bb2e0c6c-1c34-a49c-713a-2eed3808461b.png" />
            </a>
            <a href="https://www.linkedin.com/in/contraplano-medios-de-comunicacion-periodico-tv/" rel="noopener" target="_blank">
                <img alt="LinkedIn" src="https://mcusercontent.com/7bd6796c3adf05ff4cb6235ff/_thumbs/93610422-da76-24a8-755c-46ba67d4c803.png" />
            </a>
            <a href="https://www.whatsapp.com/channel/0029VaOv2xdBA1eqf5k1Gr3B" rel="noopener" target="_blank">
                <img alt="WhatsApp" src="https://mcusercontent.com/7bd6796c3adf05ff4cb6235ff/images/990a6bd0-3a92-092d-a03c-53268705cadf.png" />
            </a>
        </div>

        
    </footer>

</div>

<?php
if($full_html){
?>

</body>
</html>

<?php
}else{
?>

</div>

<?php
}

return ob_get_clean();

}

}

?>