<?php

declare(strict_types=1);

namespace ProudNerds\PnBackendManual\Rendering\Node;

use League\CommonMark\Node\Block\AbstractBlock;

/**
 * An image with the line in italics right below it as caption; holds the image and a FigureCaption.
 */
final class Figure extends AbstractBlock {}
