<?php

function metaTitle()
{
    return 'Football Friendlies is Irelands No.1 largest Football networking platform.';
}

function metaKeywords()
{
    return ['Football Friendlies, Football, groups'];
}
function metaDescription()
{
    return 'Football Friendlies is Irelands No.1 largest Football networking platform. We pride ourselves on our
    professional and user-friendly site. Football Friendlies guarantee all genders and all age
    groups Friendlies in the most convenient way.';
}

// function str_limit($text, $limit){
//    return Str::limit($text, $limit);
// }

function getAge($dob)
{
    $dob = str_replace('-', '/', $dob);
    $birthDate = explode('/', $dob);
    //get age from date or birthdate
    $age = (date('Ym', date('U', mktime(0, 0, 0, $birthDate[0], $birthDate[1], $birthDate[2]))) > date('Ym')
        ? ((date('Y') - $birthDate[0]) - 1)
        : (date('Y') - $birthDate[0]));

    return $age;
}
if (!function_exists('admin')) {
    function admin()
    {
        return auth()->guard('admin')->user();
    }
}

 function getClientIP()
 {
     foreach (['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR'] as $key) {
         if (array_key_exists($key, $_SERVER) === true) {
             foreach (explode(',', $_SERVER[$key]) as $ip) {
                 $ip = trim($ip); // just to be safe
                 if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                     return $ip;
                 }
             }
         }
     }

     return request()->ip(); // it will return server ip when no client ip found
 }

function ip_details()
{
    $ip = getClientIP();
    $json = file_get_contents("https://ipinfo.io/{$ip}/geo");
    $details = json_decode($json, true);

    return $details;
}
function format_size($size)
{
    $sizes = [' Bytes', ' KB', ' MB', ' GB', ' TB', ' PB', ' EB', ' ZB', ' YB'];
    if ($size == 0) {
        return 'n/a';
    } else {
        return round($size / pow(1024, ($i = floor(log($size, 1024)))), 2).$sizes[$i];
    }
}
function humanDate($date)
{
    return date('M jS, Y', strtotime($date));
}
function flushSession()
{
    session()->forget('sale_id');
    session()->forget('address');
    session()->forget('address_status');
    session()->forget('package_id');
    session()->forget('is_package');
}
function time_elapsed_string($datetime, $full = false)
{
    if ($datetime == null) {
        return 'Null';
    }
    $now = new DateTime();
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = [
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    ];
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k.' '.$v.($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) {
        $string = array_slice($string, 0, 1);
    }

    return $string ? implode(', ', $string).' ago' : 'just now';
}
function random_username($string)
{
    $lastname = strtolower(substr($string, 0, 4));
    $nrRand = rand(0, 10000);

    return $lastname.$nrRand;
}
/**
 * URL before:
 * https://example.com/orders/123?order=ABC009&status=shipped.
 *
 * 1. remove_query_params(['status'])
 * 2. remove_query_params(['status', 'order'])
 *
 * URL after:
 * 1. https://example.com/orders/123?order=ABC009
 * 2. https://example.com/orders/123
 */
function remove_query_params(array $params = [])
{
    $url = url()->current(); // get the base URL - everything to the left of the "?"
    $query = request()->query(); // get the query parameters (what follows the "?")

    foreach ($params as $param) {
        unset($query[$param]); // loop through the array of parameters we wish to remove and unset the parameter from the query array
    }

    return $query ? $url.'?'.http_build_query($query) : $url; // rebuild the URL with the remaining parameters, don't append the "?" if there aren't any query parameters left
}

/**
 * URL before:
 * https://example.com/orders/123?order=ABC009.
 *
 * 1. add_query_params(['status' => 'shipped'])
 * 2. add_query_params(['status' => 'shipped', 'coupon' => 'CCC2019'])
 *
 * URL after:
 * 1. https://example.com/orders/123?order=ABC009&status=shipped
 * 2. https://example.com/orders/123?order=ABC009&status=shipped&coupon=CCC2019
 */
function add_query_params(array $params = [])
{
    $query = array_merge(
        request()->query(),
        $params
    ); // merge the existing query parameters with the ones we want to add

    return url()->current().'?'.http_build_query($query); // rebuild the URL with the new parameters array
}

function parseVideos($videoString = null)
{
    // return data
    $videos = [];

    if (!empty($videoString)) {
        // split on line breaks
        $videoString = stripslashes(trim($videoString));
        $videoString = explode("\n", $videoString);
        $videoString = array_filter($videoString, 'trim');
        // dd($videoString);
        // check each video for proper formatting
        foreach ($videoString as $video) {
            // check for iframe to get the video url
            if (strpos($video, 'iframe') !== false) {
                // retrieve the video url
                $anchorRegex = '/src="(.*)?"/isU';
                $results = [];
                if (preg_match($anchorRegex, $video, $results)) {
                    $link = trim($results[1]);
                }
            } elseif (strpos($video, 'oembed') !== false) {
                // dd($video);
                // retrieve the video url
                $anchorRegex = '/url="(.*)?"/';
                $results = [];
                if (preg_match($anchorRegex, $video, $results)) {
                    $link = trim($results[1]);
                }
            } else {
                // we already have a url
                $link = $video;
            }

            // if we have a URL, parse it down
            if (!empty($link)) {
                // initial values
                $video_id = null;
                $videoIdRegex = null;
                $results = [];

                // check for type of youtube link
                if (strpos($link, 'youtu') !== false) {
                    if (strpos($link, 'youtube.com') !== false) {
                        // works on:
                        // http://www.youtube.com/embed/VIDEOID
                        // http://www.youtube.com/embed/VIDEOID?modestbranding=1&amp;rel=0
                        // http://www.youtube.com/v/VIDEO-ID?fs=1&amp;hl=en_US
                        $videoIdRegex = '/youtube.com\/(?:embed|v){1}\/([a-zA-Z0-9_-]+)\??/i';
                    } elseif (strpos($link, 'youtu.be') !== false) {
                        // works on:
                        // http://youtu.be/daro6K6mym8
                        $videoIdRegex = '/youtu.be\/([a-zA-Z0-9_]+)\??/i';
                    }
                    if ($videoIdRegex !== null) {
                        if (preg_match($videoIdRegex, $link, $results)) {
                            $embed_str = 'http://www.youtube.com/embed/%s';
                            $video_str = 'http://www.youtube.com/watch?v=%s';
                            $thumbnail_str = 'http://img.youtube.com/vi/%s/2.jpg';
                            $fullsize_str = 'http://img.youtube.com/vi/%s/0.jpg';
                            $video_id = $results[1];
                        }
                    }
                }

                // handle vimeo videos
                elseif (strpos($video, 'vimeo') !== false) {
                    if (strpos($video, 'player.vimeo.com') !== false) {
                        // works on:
                        // http://player.vimeo.com/video/37985580?title=0&amp;byline=0&amp;portrait=0
                        $videoIdRegex = '/player.vimeo.com\/video\/([0-9]+)\??/i';
                    } else {
                        // works on:
                        // http://vimeo.com/37985580
                        $videoIdRegex = '/vimeo.com\/([0-9]+)\??/i';
                    }

                    if ($videoIdRegex !== null) {
                        if (preg_match($videoIdRegex, $link, $results)) {
                            $video_id = $results[1];

                            // get the thumbnail
                            try {
                                $hash = unserialize(file_get_contents("http://vimeo.com/api/v2/video/$video_id.php"));
                                if (!empty($hash) && is_array($hash)) {
                                    $embed_str = 'http://vimeo.com/moogaloop.swf?clip_id=%s';
                                    $video_str = 'http://vimeo.com/moogaloop.swf?clip_id=%s';
                                    $thumbnail_str = $hash[0]['thumbnail_small'];
                                    $fullsize_str = $hash[0]['thumbnail_large'];
                                } else {
                                    // don't use, couldn't find what we need
                                    unset($video_id);
                                }
                            } catch (Exception $e) {
                                unset($video_id);
                            }
                        }
                    }
                }

                // check if we have a video id, if so, add the video metadata
                if (!empty($video_id)) {
                    // add to return
                    $videos[] = [
                        'embed' => sprintf($embed_str, $video_id),
                        'url' => sprintf($video_str, $video_id),
                        'thumbnail' => sprintf($thumbnail_str, $video_id),
                        'fullsize' => sprintf($fullsize_str, $video_id),
                    ];
                }
            }
        }
    }

    // return array of parsed videos
    return $videos;
}
function generateRandomString($length = 10)
{
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; ++$i) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }

    return $randomString;
}
function orderNumber($userId)
{
    return 'ORD-'.rand(100000, 999999).$userId;
}
function reference()
{
    return 'CART-'.uniqid();
}

function sendMessage($to, $message)
{
    // Configuration variables
    $type = 'json';
    $id = 'rchhsabroad';
    $pass = 'abroad519'; 
    $lang = 'English';
    $mask = 'HS ABROAD';
    // Prepare data for POST request
    $data =
'id='.$id.'&pass='.$pass.'&msg='.$message.'&to='.$to.'&lang='.$lang.'&mask='.$mask.'&type='.$type;
    // Send the POST request with cURL
    $ch = curl_init('http://www.outreach.pk/api/sendsms.php/sendsms/url');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $result = curl_exec($ch); //This is the result from Outreach
    curl_close($ch);

    return $result;
}
