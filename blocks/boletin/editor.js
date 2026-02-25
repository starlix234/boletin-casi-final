( function ( blocks, element, blockEditor, components, data ) {

    var el          = element.createElement;
    var useSelect   = data.useSelect;
    var InspectorControls = blockEditor.InspectorControls;
    var PanelBody   = components.PanelBody;
    var TextControl = components.TextControl;
    var Button      = components.Button;
    var Spinner     = components.Spinner;
    var useState    = element.useState;
    var useEffect   = element.useEffect;

    blocks.registerBlockType( 'newestler/boletin', {

        edit: function ( props ) {
            var attributes  = props.attributes;
            var setAttributes = props.setAttributes;

            var _useState       = useState( '' );
            var previewHTML     = _useState[0];
            var setPreviewHTML  = _useState[1];

            var _useStateLoad   = useState( false );
            var loading         = _useStateLoad[0];
            var setLoading      = _useStateLoad[1];

            var _useStateMsg    = useState( '' );
            var mensaje         = _useStateMsg[0];
            var setMensaje      = _useStateMsg[1];

            // Cargar preview via AJAX
            function cargarPreview() {
                setLoading( true );
                setMensaje( '' );
                setPreviewHTML( '' );

                var data = new FormData();
                data.append( 'action',     'newestler_preview' );
                data.append( 'nonce',      newestlerBlock.nonce );
                data.append( 'start_date', attributes.startDate || '' );
                data.append( 'end_date',   attributes.endDate   || '' );

                fetch( newestlerBlock.ajaxUrl, {
                    method: 'POST',
                    body:   data,
                } )
                .then( function(r){ return r.json(); } )
                .then( function(res) {
                    if ( res.success ) {
                        setPreviewHTML( res.data.html );
                    } else {
                        setMensaje( 'Error: ' + ( res.data || 'No se pudo generar el boletín.' ) );
                    }
                    setLoading( false );
                } )
                .catch( function() {
                    setMensaje( 'Error de conexión al generar el boletín.' );
                    setLoading( false );
                } );
            }

            // Descargar HTML
            function descargar() {
                if ( ! previewHTML ) return;

                var fecha  = new Date();
                var nombre = 'boletin-'
                    + fecha.getFullYear()
                    + '-' + String( fecha.getMonth() + 1 ).padStart( 2, '0' )
                    + '-' + String( fecha.getDate() ).padStart( 2, '0' )
                    + '.html';

                var blob = new Blob( [ previewHTML ], { type: 'text/html;charset=utf-8;' } );
                var url  = URL.createObjectURL( blob );
                var a    = document.createElement( 'a' );
                a.href     = url;
                a.download = nombre;
                document.body.appendChild( a );
                a.click();
                document.body.removeChild( a );
                URL.revokeObjectURL( url );
            }

            return [
                // Panel lateral del editor
                el( InspectorControls, { key: 'inspector' },
                    el( PanelBody, { title: 'Rango de fechas', initialOpen: true },
                        el( TextControl, {
                            label:    'Fecha inicio (YYYY-MM-DD)',
                            help:     'Dejar vacío para usar la semana pasada automáticamente.',
                            value:    attributes.startDate,
                            onChange: function(v){ setAttributes({ startDate: v }); },
                            placeholder: 'ej: 2026-02-17',
                        } ),
                        el( TextControl, {
                            label:    'Fecha fin (YYYY-MM-DD)',
                            value:    attributes.endDate,
                            onChange: function(v){ setAttributes({ endDate: v }); },
                            placeholder: 'ej: 2026-02-23',
                        } )
                    )
                ),

                // Contenido del bloque en el editor
                el( 'div', { key: 'content', className: 'newestler-editor-block' },

                    // Cabecera del bloque
                    el( 'div', { className: 'nw-block-header' },
                        el( 'strong', {}, ' Newestler · Boletín Semanal' ),
                        el( 'span', { className: 'nw-block-badge' }, 'Solo visible en el editor' )
                    ),

                    // Botones de acción
                    el( 'div', { className: 'nw-block-actions' },
                        el( Button, {
                            variant:  'primary',
                            onClick:  cargarPreview,
                            disabled: loading,
                        }, loading ? el( Spinner ) : '▶ Generar boletín' ),

                        previewHTML && el( Button, {
                            variant: 'secondary',
                            onClick: descargar,
                            style:   { marginLeft: '10px' },
                        }, '⬇ Descargar HTML' )
                    ),

                    // Mensaje de error
                    mensaje && el( 'div', { className: 'nw-block-error' }, mensaje ),

                    // Preview
                    previewHTML && el( 'div', {
                        className: 'nw-block-preview',
                        dangerouslySetInnerHTML: { __html: previewHTML },
                    } )
                )
            ];
        },

        // El bloque no renderiza NADA en el frontend
        save: function () {
            return null;
        },
    } );

} )(
    window.wp.blocks,
    window.wp.element,
    window.wp.blockEditor,
    window.wp.components,
    window.wp.data
);
