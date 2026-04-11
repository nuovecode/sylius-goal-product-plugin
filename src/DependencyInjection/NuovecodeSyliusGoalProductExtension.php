<?php

declare(strict_types=1);

namespace Nuovecode\SyliusGoalProductPlugin\DependencyInjection;

use Nuovecode\SyliusGoalProductPlugin\Entity\CustomerGoalProgress;
use Nuovecode\SyliusGoalProductPlugin\Entity\CustomerGoalProgressInterface;
use Nuovecode\SyliusGoalProductPlugin\Entity\Milestone;
use Nuovecode\SyliusGoalProductPlugin\Entity\MilestoneInterface;
use Nuovecode\SyliusGoalProductPlugin\Entity\MilestonePayment;
use Nuovecode\SyliusGoalProductPlugin\Entity\MilestonePaymentInterface;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

final class NuovecodeSyliusGoalProductExtension extends Extension implements PrependExtensionInterface
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $loader = new YamlFileLoader($container, new FileLocator(__DIR__ . '/../Resources/config'));
        $loader->load('services.yaml');
    }

    public function prepend(ContainerBuilder $container): void
    {
        $container->prependExtensionConfig('doctrine', [
            'orm' => [
                'mappings' => [
                    'NuovecodeSyliusGoalProductPlugin' => [
                        'is_bundle' => false,
                        'type'      => 'attribute',
                        'dir'       => __DIR__ . '/../Entity',
                        'prefix'    => 'Nuovecode\SyliusGoalProductPlugin\Entity',
                        'alias'     => 'NuovecodeSyliusGoalProductPlugin',
                    ],
                ],
            ],
        ]);

        $container->prependExtensionConfig('sylius_resource', [
            'resources' => [
                'nuovecode_goal_product.milestone' => [
                    'classes' => [
                        'model'     => Milestone::class,
                        'interface' => MilestoneInterface::class,
                    ],
                ],
                'nuovecode_goal_product.customer_goal_progress' => [
                    'classes' => [
                        'model'     => CustomerGoalProgress::class,
                        'interface' => CustomerGoalProgressInterface::class,
                    ],
                ],
                'nuovecode_goal_product.milestone_payment' => [
                    'classes' => [
                        'model'     => MilestonePayment::class,
                        'interface' => MilestonePaymentInterface::class,
                    ],
                ],
            ],
        ]);
    }
}
