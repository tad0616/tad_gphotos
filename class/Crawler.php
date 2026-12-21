<?php

namespace XoopsModules\Tad_gphotos;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

use GuzzleHttp\Client;

class Crawler
{

    /**
     * @var Client
     */
    // private Client $client;

    private $client;

    /**
     * @var array
     */
    private $data;

    /**
     * Crawler constructor.
     * @param Client $client
     */

    public function __construct(?Client $client = null)
    {
        $this->client = $client ?? new Client();
    }

    /**
     * Fetch a google photo album using the public url
     * will return:
     *  id: id of the album
     *  name: name of the album
     *  images[]:
     *      id: id of the image
     *      url: the base url to download the image
     *      width: the max width of the image
     *      height: the max height of the image
     *
     * @param $url
     * @return array
     */

    public function getAlbum($url)
    {
        // 正規化網址（移除多帳號登入的 /u/<序號>/ 段），不合法則不擷取
        $url = Tools::normalize_google_photos_url($url);
        if ($url === '') {
            return false;
        }

        try {
            $response = $this->client->get($url, [
                'http_errors'     => false,
                'timeout'         => 15,
                'connect_timeout' => 10,
                'allow_redirects' => false,
            ]);
        } catch (\Throwable $e) {
            return false;
        }

        if ($response->getStatusCode() !== 200) {
            return false;
        }
        $html = $response->getBody()->getContents();

        $re = '/<script class="ds:1" nonce="[^"]+">AF_initDataCallback\(\{[^<]+, data:([^<]+)\}\);<\/script>/m';
        if (!preg_match_all($re, $html, $matches, PREG_SET_ORDER, 0) || empty($matches[0][1])) {
            return false;
        }

        $json = $matches[0][1];
        $json = str_replace(", sideChannel: {}", '', $json);
        $data = json_decode($json, true);
        if (!is_array($data) || !isset($data[1]) || !is_array($data[1])) {
            return false;
        }

        $images = [];
        foreach ($data[1] as $image) {
            if (!isset($image[0], $image[1][0], $image[1][1], $image[1][2])) {
                continue;
            }
            $images[] = [
                'id'     => (string) $image[0],
                // default url
                'url'    => (string) $image[1][0],
                // max size
                'width'  => (int) $image[1][1],
                'height' => (int) $image[1][2],
            ];
        }

        $this->data = [
            'id'     => (string) ($data[3][0] ?? ''),
            'name'   => (string) ($data[3][1] ?? ''),
            'images' => $images,
        ];
        return $this->data;
    }
}
