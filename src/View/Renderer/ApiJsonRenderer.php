<?php declare(strict_types=1);

namespace ApiUnescapedJson\View\Renderer;

use ApiUnescapedJson\Stdlib\JsonUnescaped as Json;
use JsonSerializable;
use Laminas\Stdlib\ArrayUtils;
use Laminas\View\Exception;
use Laminas\View\Model\JsonModel;
use Laminas\View\Model\ModelInterface as Model;
use Omeka\Api\Exception\ValidationException;
use Omeka\Api\Response;
use Traversable;

/**
 * JSON renderer for API responses with unescaped output and
 * support for event "api.output.serialize".
 */
class ApiJsonRenderer extends \Omeka\View\Renderer\ApiJsonRenderer
{
    protected $eventManager = null;

    public function render($model, $values = null)
    {
        $response = $model->getApiResponse();
        $exception = $model->getException();

        if ($response instanceof Response) {
            $payload = $response->getContent();
        } elseif ($exception instanceof ValidationException) {
            $errors = $exception->getErrorStore()->getErrors();
            $payload = ['errors' => $errors];
        } elseif ($exception instanceof \Exception) {
            $payload = [
                'errors' => [
                    'error' => $exception->getMessage(),
                ],
            ];
        } else {
            $payload = $response;
        }

        if (null === $payload) {
            return null;
        }

        $jsonpCallback = $model->getOption('callback');
        if (null !== $jsonpCallback) {
            $this->setJsonpCallback($jsonpCallback);
        }

        $nameOrModel = &$payload;
        $values = null;
        $prettyPrint = null !== $model->getOption(
            'pretty_print'
        );

        if ($nameOrModel instanceof Model) {
            if ($nameOrModel instanceof JsonModel) {
                $children = $this->recurseModel(
                    $nameOrModel, false
                );
                $this->injectChildren(
                    $nameOrModel, $children
                );
                $values = $nameOrModel->serialize();
                if ($prettyPrint) {
                    $values = Json::prettyPrint($values);
                }
            } else {
                $values = $this->recurseModel($nameOrModel);
                $values = Json::encode($values, false, [
                    'prettyPrint' => $prettyPrint,
                ]);
            }
            if ($this->hasJsonpCallback()) {
                $values = $this->jsonpCallback
                    . '(' . $values . ');';
            }
            return $this->renderReturn(
                $model, $payload, $values
            );
        }

        if (null === $values) {
            if (!is_object($nameOrModel)
                || $nameOrModel instanceof JsonSerializable
            ) {
                $return = Json::encode(
                    $nameOrModel, false,
                    ['prettyPrint' => $prettyPrint]
                );
            } elseif ($nameOrModel instanceof Traversable) {
                $nameOrModel = ArrayUtils::iteratorToArray(
                    $nameOrModel
                );
                $return = Json::encode(
                    $nameOrModel, false,
                    ['prettyPrint' => $prettyPrint]
                );
            } else {
                $return = Json::encode(
                    get_object_vars($nameOrModel), false,
                    ['prettyPrint' => $prettyPrint]
                );
            }
            if ($this->hasJsonpCallback()) {
                $return = $this->jsonpCallback
                    . '(' . $return . ');';
            }
            return $this->renderReturn(
                $model, $payload, $return
            );
        }

        throw new Exception\DomainException(sprintf(
            '%s: Do not know how to handle operation'
            . ' when both $nameOrModel and $values'
            . ' are populated',
            __METHOD__
        ));
    }

    protected function renderReturn($model, $payload, $output)
    {
        if (!$this->eventManager) {
            return $output;
        }

        $args = $this->eventManager->prepareArgs([
            'model' => $model,
            'payload' => $payload,
            'format' => $this->format,
            'output' => $output,
        ]);
        $this->eventManager->trigger(
            'api.output.serialize', $this, $args
        );
        return $args['output'];
    }
}
