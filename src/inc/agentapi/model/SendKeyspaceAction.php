<?php

declare(strict_types=1);

namespace Hashtopolis\inc\agentapi\model;

use Hashtopolis\dba\models\Agent;
use Hashtopolis\inc\agent\PActions;
use Hashtopolis\inc\agent\PQuery;
use Hashtopolis\inc\agent\PQuerySendKeyspace;
use Hashtopolis\inc\agentapi\common\AgentAction;
use Hashtopolis\inc\agentapi\common\AgentResponseTrait;
use Hashtopolis\inc\defines\DServerLog;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Psr7\Response;

/**
 * PSR-7 controller for the ``sendKeyspace`` action.
 *
 * The keyspace of a task is calculated by the server itself (see
 * ``KeyspaceUtils`` and the ``calculate_keyspace`` background job), agents are
 * never asked to measure it anymore. The action stays registered, so agents
 * which still send a keyspace get a protocol-conformant answer, but the
 * reported value is never stored: the request is answered with an error.
 */
final class SendKeyspaceAction implements AgentAction {
    use AgentResponseTrait;

  public function __invoke(Request $request, Response $response): ResponseInterface {
      $body = $request->getParsedBody();
    if (!is_array($body)) {
        $body = [];
    }

    if (!isset($body[PQuery::TOKEN]) || !isset($body[PQuerySendKeyspace::KEYSPACE]) || !isset($body[PQuerySendKeyspace::TASK_ID])) {
        return $this->error($response, PActions::SEND_KEYSPACE, 'Invalid keyspace query!');
    }

      /** @var Agent $agent */
      $agent = $request->getAttribute(AgentAction::AGENT_ATTRIBUTE);
      $this->updateAgent($agent, PActions::SEND_KEYSPACE);

      DServerLog::log(DServerLog::DEBUG, 'Agent sent a keyspace, which is ignored as the server calculates it', [$agent]);
      return $this->error($response, PActions::SEND_KEYSPACE, 'The keyspace of tasks is calculated by the server, agents do not send it!');
  }
}
