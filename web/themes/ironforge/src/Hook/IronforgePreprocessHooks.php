<?php
namespace Drupal\ironforge\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\paragraphs\ParagraphInterface;

class IronforgePreprocessHooks {

  #[Hook('preprocess_paragraph__pricing')]
  public function preprocessParagraphPricing(array &$variables): void {
    $paragraph = $variables['paragraph'];
    $variables['pricing_options'] = [];

    if (!($paragraph instanceof ParagraphInterface) || $paragraph->get('field_pricing_items')->isEmpty()) {
      return;
    }

    foreach ($paragraph->get('field_pricing_items')->referencedEntities() as $card) {
      if ($card->hasField('field_pricing_options')) {
        $variables['plan_details'][] = [
          'id' => $card->id(),
          'name' => $card->get('field_name')->value,
          'description' => $card->get('field_description')->value,
          'prices' => $card->get('field_pricing_options')->view('default'),
        ];
      }
    }
  }

}
