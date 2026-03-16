<?php declare(strict_types=1);

namespace ApiUnescapedJson\Service;

use ApiUnescapedJson\View\Renderer\ApiJsonRenderer;
use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class ViewApiJsonRendererFactory implements FactoryInterface
{
    public function __invoke(
        ContainerInterface $services,
        $requestedName,
        ?array $options = null
    ) {
        return new ApiJsonRenderer(
            $services->get('EventManager')
        );
    }
}
