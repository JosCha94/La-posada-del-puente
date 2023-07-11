<?php

/**
 * Render image by ID
 * Require AFC plugin
 */
function render_image($id, $attr = "")
{
  //If not exist $id return null
  if (!$id) return null;
  if (is_array($id)) $id = $id['ID'];
  $attr = is_array($attr) ? get_attr($attr) : array("class" => $attr);
  //If $id is array then extract $id['ID'] and find image by ID
  if (is_array($id)) {
    if (array_key_exists('ID', $id)) {
      return wp_get_attachment_image($id['ID'], "full", false, $attr);
    }
    return null;
  }

  return wp_get_attachment_image($id, "full", false, $attr);
}

// function get_attributes ($array){
//   if(!is_array($array)) return '';
//   $attributes = implode( ' ', array_filter( array_map( function ( $key, $value ) {
//     return $value ? $key . '="' . htmlspecialchars( $value ) . '"' : false;
//   }, array_keys( $array ), $array ) ) );

//   return $attributes;
// }

function get_url_dir_image($path)
{
  if (!$path) return '';
  $path = get_stylesheet_directory_uri() . '/public/' . $path;
  return $path;
}

function render_dir_image($path, $attr = "")
{
  $path = get_stylesheet_directory_uri() . '/public/' . $path;
  $attributes = is_array($attr) ? get_attr($attr) : 'class="' . $attr . '"';
?>
  <img src="<?= $path ?>" <?= $attributes ?>>
<?php
}

function get_id_youtube($url = null)
{
  $new_url = null;
  if ($url) :
    parse_str(parse_url($url, PHP_URL_QUERY), $array_vars);
    $new_url = $array_vars ? $array_vars['v'] : null;
  endif;
  if (!$new_url) $new_url = explode('/', $url)[3];
  if ($new_url == "embed") $new_url = explode('/', $url)[4];
  return $new_url;
}



/**
 * get image by ID
 * Require AFC plugin
 */
function get_image_url($id, string $default = ''): string
{
  if (is_array($id)) $id = $id['ID'];

  return ($id) ? wp_get_attachment_image_url($id, "full", false) : $default;
}








/**
 * @param string {$value}
 * @param string {$default}
 * @return 
 */

function default_value($value, string $default = '')
{
  if (!$value || $value == null) return $default;
  return $value;
}








/**
 * @param array {$anchor}
 * @param array {$attr}
 * @param string {$default_label}
 * 
 */
function render_anchor($anchor = [], array $attr = [], string $default_label = '')
{
  if (is_array($anchor) || isset($anchor) || count($anchor) > 0) {

    $url = $anchor ? $anchor['url'] : '#';
    $label = default_value($anchor ? $anchor['title'] : '', $default_label);
    $target = $anchor ? $anchor['target'] : '_self';

    $attr = get_attr($attr);

    $anchor = "
      <a href='$url' target='$target' $attr>
        {$label}
      </a>
    ";
    return $anchor;
  }
  return "";
}








function get_attr(array $arr)
{
  $str = http_build_query($arr, '', ' ');
  $str = str_replace(['=', '&'], ['="', '" '], $str);
  $str = urldecode($str);
  return $str . '"';
}









/**
 * @todo Request Funcion similar to fetch in javascript
 */

function fetch(
  string $url,
  array $options = [
    'headers' => [],
    'method' => 'GET',
    'body' => []
  ]
) {
  if (!isset($url)) {
    throw new Exception("URL Not Found", 1);
    return;
  }

  $curl = curl_init();

  curl_setopt_array($curl, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => "",
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => $options['method'],
    CURLOPT_POSTFIELDS => $options['body'],
    CURLOPT_HTTPHEADER => $options['headers'],
  ]);

  $response = curl_exec($curl);

  $err = curl_error($curl);

  if ($err) {
    throw new Exception('Curl err: ' . $err);
    return;
  }

  curl_close($curl);

  return $response;
}










function get_asset(string $path = '')
{
  return get_stylesheet_directory_uri() . '/public' . $path;
}






function has_data(string $key, array $data)
{
  if (array_key_exists($key, $data)) {
    return isset($data[$key]);
  }
  return false;
}




function get_data(string $key, $data)
{
  if (!is_array($data))  return null;
  if (array_key_exists($key, $data)) return $data[$key];
  return null;
}


function get_site_logo(array $attr = [])
{
  $logo = get_theme_mod('custom_logo');
  if (!$logo) return null;
  return wp_get_attachment_image($logo, 'full', false, $attr);
}
