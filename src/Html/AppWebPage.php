<?php

namespace Html;

class AppWebPage extends WebPage
{
    public function __construct(string $title = "")
    {
        parent::__construct($title);
        parent::appendCssUrl("/css/style.css");
    }

    public function toHtml(): string
    {
        /*
        $html = '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">';
        $html .= '<title>'.$this->title.'</title><meta name="viewport" content="width=device-width,initial-scale=1">';
        $html .= $this->head.'</head>';
        $html .= '<body><header><h1>'.$this->title.'<h1></header>';
        $html .= '<main><div class=".list">'.$this->body.'</div></main>';
        $html .= '<p></p>'.'<p><footer>Dernière modification  : '.$this->getLastModification().'</footer></p>'.'</body></html>';
        return $html;getName
        */
        return <<<HTML
        <!DOCTYPE html>
        <html lang="en">
            <head>
                <meta charset="UTF-8">
                <title>$this->title</title>
                <meta name="viewport" content="width=device-width,initial-scale=1">
                $this->head
            </head>
            <body>
                <div class="header"><h1>$this->title<h1></div>
                    <div class="content">
                        <div class="menu">
                        $this->body
                    </div>
                    </div>
                <div class="footer">Dernière modification : {$this->getLastModification()}</div>
            </body>
        </html>
        HTML;
    }
}
