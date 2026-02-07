<?php

namespace Drupal\Tests\drupal_htmx_ajax_replacement_demo\Unit;

use Drupal\drupal_htmx_ajax_replacement_demo\Controller\HtmxDemoController;
use Drupal\Tests\UnitTestCase;
use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\Datetime\DateFormatterInterface;

/**
 * Unit tests for the HTMX Demo Controller.
 *
 * @group drupal_htmx_ajax_replacement_demo
 */
class HtmxDemoUnitTest extends UnitTestCase {

  /**
   * Tests the time method returns valid HTML.
   */
  public function testTime() {
    $time_prophecy = $this->prophesize(TimeInterface::class);
    $time_prophecy->getCurrentTime()->willReturn(1234567890);
    $time = $time_prophecy->reveal();

    $date_formatter_prophecy = $this->prophesize(DateFormatterInterface::class);
    $date_formatter_prophecy->format(1234567890, 'long')
      ->willReturn('Friday, February 13, 2009 - 11:31');
    $date_formatter = $date_formatter_prophecy->reveal();

    $controller = new HtmxDemoController($time, $date_formatter);

    // Mock string translation service since we use $this->t().
    // The controller uses $this->getStringTranslation()->translate().
    $string_translation = $this->getStringTranslationStub();
    $controller->setStringTranslation($string_translation);

    $response = $controller->time();
    $content = $response->getContent();

    $this->assertStringContainsString('Server time updated via HTMX', $content);
    $this->assertStringContainsString('Friday, February 13, 2009 - 11:31', $content);
    $this->assertStringContainsString('<div class="messages', $content);
  }

}
