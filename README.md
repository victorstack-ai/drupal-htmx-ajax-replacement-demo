# HTMX Ajax Replacement Demo

This project serves as a proof-of-concept and educational demo for the
**"HTMX Now in Drupal Core"** initiative. It demonstrates how Drupal's
traditional jQuery-based Ajax API can be replaced or augmented by HTMX, offering
a simpler, declarative model for dynamic interactions.

## Context: The Ajax API Replacement Initiative

Drupal's `Drupal.ajax` system was revolutionary when introduced (Drupal 7),
abstracting complex DOM manipulations into server-side PHP commands. However, it
relies heavily on jQuery and a custom JSON protocol.

HTMX offers a modern alternative:
1.  **Declarative:** Interactions are defined in HTML attributes (`hx-get`,
    `hx-target`), not JavaScript config.
2.  **HTML-over-the-wire:** The server returns standard HTML fragments, not
    proprietary JSON commands.
3.  **Simpler Backend:** Controllers return render arrays or HTML strings
    directly.
4.  **No Custom JS:** Drastically reduces the amount of custom JavaScript needed
    for typical interactions.

## How this Demo Works

This module provides a route `/htmx-demo` that loads the HTMX library and a
simple interface.

### The "Old" Way (Drupal Ajax)
1.  User clicks link.
2.  `Drupal.ajax` intercepts.
3.  Request sent to server.
4.  Server builds `AjaxResponse`.
5.  Server adds `ReplaceCommand`, `HtmlCommand`, etc.
6.  Server returns JSON.
7.  Client parses JSON, finds jQuery element, performs manipulation.

### The HTMX Way (This Demo)
1.  User clicks `<button hx-get="/htmx-demo/time" hx-target="#container">`.
2.  HTMX intercepts.
3.  Request sent to server.
4.  Server returns standard HTML string (e.g., `<div>Time: 12:00</div>`).
5.  HTMX swaps the HTML into `#container`.

## Setup

1.  Enable the module `drupal_htmx_ajax_replacement_demo`.
2.  Visit `/htmx-demo`.
3.  Click "Get Server Time (HTMX)".

## Future in Core?

This demo simulates what a core integration might look like:
- HTMX library included in core.
- New `Form` or `Link` attributes in the Render API to output `hx-*` attributes
  automatically.
- A streamlined controller response type for HTML fragments.
