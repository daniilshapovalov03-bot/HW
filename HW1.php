<?php

error_reporting(-1);

class Tag {
    public string $name;
    public array $attrs = [];

    public function __construct(string $name) {
        $this->name = $name;
    }

    public function attr(string $name, string $value) {
        $this->attrs[$name] = $value;
        return $this;
    }

    protected function renderAttributes(): string {
        $parts = [];
        foreach ($this->attrs as $k => $v) {
            $parts[] = $k . '="' . $v . '"';
        }
        return $parts ? ' ' . implode(' ', $parts) : '';
    }

    public function render(): string {
        return '';
    }
}

class SingleTag extends Tag {
    public function render(): string {
        return '<' . $this->name . $this->renderAttributes() . '>';
    }
}

class PairTag extends Tag {
    protected array $children = [];

    // добавляем потомка (другой тег или текст)
    public function appendChild($child) {
        $this->children[] = $child;
        return $this;
    }

    public function render(): string {
        $html = '<' . $this->name . $this->renderAttributes() . '>';
        foreach ($this->children as $child) {
            $html .= $child instanceof Tag ? $child->render() : $child;
        }
        $html .= '</' . $this->name . '>';
        return $html;
    }
}

$img = new SingleTag('img');
$img->attr('src', './nz')->attr('alt', 'nz');

$hr = new SingleTag('hr');

$a = new PairTag('a');
$a->attr('href', './nz');
$a->appendChild($img);
$a->appendChild($hr);
$a->appendChild("Кликни сюда");

echo $a->render();
