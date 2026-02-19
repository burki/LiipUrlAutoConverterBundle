<?php

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

return static function (ContainerConfigurator $container) {
    $services = $container->services();
    $parameters = $container->parameters();

    $services->set('liip_url_auto_converter.twig.extension', \Liip\UrlAutoConverterBundle\Extension\UrlAutoConverterTwigExtension::class)
        ->tag('twig.extension')
        ->call('setLinkClass', ['%liip_url_auto_converter.linkclass%'])
        ->call('setTarget', ['%liip_url_auto_converter.target%'])
        ->call('setDebugMode', ['%liip_url_auto_converter.debugmode%']);
};
