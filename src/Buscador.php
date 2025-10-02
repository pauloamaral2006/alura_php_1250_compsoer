<?php

namespace Alura\BuscadorDeCursos;

use GuzzleHttp\ClientInterface;
use Symfony\Component\DomCrawler\Crawler;

class Buscador
{
    public function __construct(private ClientInterface $client, private Crawler $crawler)
    {
    }
    public function buscar(string $url)
    {
        $resposta = $this->client->request('GET', $url);
        $html = $resposta->getBody();
        $this->crawler->addHtmlContent($html);

        $elementosCursos = $this->crawler->filter('span.card-curso__nome');
        $cursos = [];

        foreach ($elementosCursos as $curso) {
            $cursos[] = $curso->textContent;
        }
        return $cursos;
    }
}
