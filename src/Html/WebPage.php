<?php

declare(strict_types=1);

namespace Html;

class WebPage
{
    use StringEscaper;


    protected string $head = "";

    protected string $title = "";

    protected string $body = "";

    /**
     * Constructeur
     *
     * @param string $title
     */
    public function __construct(string $title = "")
    {
        $this->title = $title;
    }
    /**
     * Retourner le contenu de $this->head.
     *
     * @return string
     */
    public function getHead()
    {
        return $this->head;
    }

    /**
     * Retourner le contenu de $this->title.
     *
     * @return string
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * Affecter le titre de la page.
     *
     * @param string $title
     */
    public function setTitle($title)
    {
        $this->title = $title;
    }

    /**
     * Retourner le contenu de $this->body.
     *
     * @return string
     */
    public function getBody()
    {
        return $this->body;
    }


    /**
     * Ajouter un contenu dans $this->body.
     *
     * @param string $content
     * @return void
     */
    public function appendContent(string $content): void
    {
        $this->body .= $content;
    }

    /**
     * Ajouter un contenu dans $this->head.
     *
     * @param string $content
     * @return void
     */
    public function appendToHead(string $content): void
    {
        $this->head .= $content;
    }

    /**
     * Ajouter un contenu CSS dans $this->head.
     *
     * @param string $css
     * @return void
     */
    public function appendCss(string $css): void
    {
        $this->head .= '<style>'.$css.'</style>';
    }


    /**
     * Ajouter l'URL d'un script CSS dans $this->head.
     *
     * @param string $url
     * @return void
     */
    public function appendCssUrl(string $url): void
    {
        $this->head .= '<link rel="stylesheet" href="'.$url.'">';
    }


    /**
     * Ajouter un contenu JavaScript dans $this->head.
     *
     * @param string $js
     * @return void
     */
    public function appendJs(string $js): void
    {
        $this->head .= '<script>'.$js.'</script>';
    }


    /**
     * Ajouter l'URL d'un script JavaScript dans $this->head.*
     *
     * @param string $url
     * @return void
     */
    public function appendJsUrl(string $url): void
    {
        $this->head .= '<script src="'.$url.'"></script>';
    }


    /**
     * Produire la page Web complète.
     *
     * @return string
     */
    public function toHTML(): string
    {
        $html = '<!DOCTYPE html><html lang="en"><meta charset="UTF-8">';
        $html .= '<head>';
        $html .= '<title>'.$this->title.'</title><meta name="viewport" content="width=device-width,initial-scale=1">';
        $html .= $this->head.'</head>';
        $html .= '<body>'.$this->body.'<p></p>'.'<div class="footer">Dernière modification  : '.$this->getLastModification().'</div>'.'</body></html>';
        return $html;

    }



    /**
     * Donner la date et l'heure de la dernière modification du script principal.
     *
     * @return string
     */
    public function getLastModification(): string
    {
        return date("F d Y H:i:s.", getlastmod());
    }


}
