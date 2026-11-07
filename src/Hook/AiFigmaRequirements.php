<?php

declare(strict_types=1);

namespace Drupal\ai_figma\Hook;

use Drupal\Core\Extension\Requirement\RequirementSeverity;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\Core\Url;
use Drupal\ai_figma\FigmaContextClient;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Status report entry for the Figma token.
 */
class AiFigmaRequirements {

  use StringTranslationTrait;

  public function __construct(
    #[Autowire(service: 'ai_figma.client')]
    protected FigmaContextClient $client,
  ) {}

  /**
   * Implements hook_runtime_requirements().
   */
  #[Hook('runtime_requirements')]
  public function runtime(): array {
    $requirements = [];
    if ($this->client->getToken() === '') {
      $requirements['ai_figma_token'] = [
        'title' => $this->t('AI Figma'),
        'value' => $this->t('No Figma token configured'),
        'severity' => RequirementSeverity::Warning,
        'description' => $this->t('Pick (or add) a Key holding your Figma personal access token at <a href=":url">the settings page</a> so the Figma design context tool can run.', [
          ':url' => Url::fromRoute('ai_figma.settings')->toString(),
        ]),
      ];
    }
    else {
      $requirements['ai_figma_token'] = [
        'title' => $this->t('AI Figma'),
        'value' => $this->t('Figma token configured'),
        'severity' => RequirementSeverity::OK,
      ];
    }
    return $requirements;
  }

}
