<?php

namespace Hashtopolis\inc\apiv2\util;

use Hashtopolis\inc\apiv2\error\ErrorHandler;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Psr7\Response;

/* Pre-parse incoming request body */
class JsonBodyParserMiddleware implements MiddlewareInterface {
  /* The whitespace JSON allows around a value */
  private const JSON_WHITESPACE = " \t\n\r";

  public function process(Request $request, RequestHandler $handler): ResponseInterface {
    $contentType = $request->getHeaderLine('Content-Type');

    if (!strstr($contentType, 'application/json') && !strstr($contentType, 'application/vnd.api+json')) {
      return $handler->handle($request);
    }

    $body = trim(file_get_contents('php://input'), self::JSON_WHITESPACE);

    /* An empty body is no body, as without a JSON content type: the parsed body stays null */
    if ($body === '') {
      return $handler->handle($request);
    }

    $contents = json_decode($body, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
      return ErrorHandler::errorResponse(new Response(), "Malformed request", 400);
    }

    /* Every body the API takes is a JSON object. The root type is checked on the text: decoding to an
       array makes [] the same as {} and null the same as no body, and withParsedBody() throws on a scalar. */
    if (!str_starts_with($body, '{')) {
      return ErrorHandler::errorResponse(new Response(), "The request body has to be a JSON object", 400);
    }

    return $handler->handle($request->withParsedBody($contents));
  }
}
