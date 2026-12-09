<?php

declare(strict_types=1);

namespace ProudNerds\PnBackendManual\Rendering\Node;

use League\CommonMark\Node\Node;
use League\CommonMark\Renderer\ChildNodeRendererInterface;
use League\CommonMark\Renderer\NodeRendererInterface;
use League\CommonMark\Util\HtmlElement;

final class FigureRenderer implements NodeRendererInterface
{
    public function render(Node $node, ChildNodeRendererInterface $childRenderer): HtmlElement
    {
        $contents = $childRenderer->renderNodes($node->children());

        return match (true) {
            $node instanceof Figure => new HtmlElement('figure', ['class' => 'manual__figure'], $contents),
            $node instanceof FigureCaption => new HtmlElement('figcaption', ['class' => 'manual__caption'], $contents),
            default => throw new \InvalidArgumentException('Incompatible node type: ' . $node::class, 1796816001),
        };
    }
}
