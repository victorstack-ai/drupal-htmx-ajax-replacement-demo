<?php

namespace Drupal\drupal_htmx_ajax_replacement_demo\Controller;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\Ajax\AjaxResponse;
use Drupal\Core\Ajax\HtmlCommand;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Datetime\DateFormatterInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for the HTMX Demo.
 */
class HtmxDemoController extends ControllerBase {

  /**
   * The time service.
   *
   * @var \Drupal\Component\Datetime\TimeInterface
   */
  protected $time;

  /**
   * The date formatter service.
   *
   * @var \Drupal\Core\Datetime\DateFormatterInterface
   */
  protected $dateFormatter;

  /**
   * Constructs a new HtmxDemoController.
   *
   * @param \Drupal\Component\Datetime\TimeInterface $time
   *   The time service.
   * @param \Drupal\Core\Datetime\DateFormatterInterface $date_formatter
   *   The date formatter service.
   */
  public function __construct(TimeInterface $time, DateFormatterInterface $date_formatter) {
    $this->time = $time;
    $this->dateFormatter = $date_formatter;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('datetime.time'),
      $container->get('date.formatter')
    );
  }

  /**
   * Renders the main demo page.
   *
   * @return array
   *   A render array.
   */
  public function index() {
    return [
      '#theme' => 'htmx_demo',
      '#attached' => [
        'library' => [
          'core/drupal.ajax',
          'drupal_htmx_ajax_replacement_demo/htmx',
        ],
      ],
    ];
  }

  /**
   * Returns a server timestamp fragment.
   *
   * In a traditional Drupal Ajax workflow, this would return an AjaxResponse
   * with commands. With HTMX, we return the simple HTML to swap.
   *
   * @return \Symfony\Component\HttpFoundation\Response
   *   The HTML fragment response.
   */
  public function time() {
    $time = $this->time->getCurrentTime();
    $formatted = $this->dateFormatter->format($time, 'long');

    $html = '<div class="messages messages--status" style="margin-top: 1em; padding: 1em; background: #e7f4e4; border: 1px solid #c5dec3; color: #1f5018;">' .
      $this->t('Server time updated via HTMX: @time', ['@time' => $formatted]) .
      '</div>';

    return new Response($html);
  }

  /**
   * Returns a server timestamp via legacy Drupal Ajax.
   *
   * @return \Drupal\Core\Ajax\AjaxResponse
   *   The Ajax response.
   */
  public function timeAjax() {
    $time = $this->time->getCurrentTime();
    $formatted = $this->dateFormatter->format($time, 'long');

    $html = '<div class="messages messages--warning" style="margin-top: 1em; padding: 1em; background: #fff4e5; border: 1px solid #f5c6cb; color: #663c00;">' .
      $this->t('Server time updated via jQuery Ajax: @time', ['@time' => $formatted]) .
      '</div>';

    $response = new AjaxResponse();
    $response->addCommand(new HtmlCommand('#time-container-ajax', $html));
    return $response;
  }

}
