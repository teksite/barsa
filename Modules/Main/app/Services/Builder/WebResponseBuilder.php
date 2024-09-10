<?php

namespace Modules\Main\Services\Builder;

use Closure;
use Illuminate\Support\Collection;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Services\WebResponse;
/**
 * @method static byResult()
 */
class WebResponseBuilder
{
    private WebResponse $webResponse;
    public function __construct()
    {
        $this->webResponse = new WebResponse();
    }

    public function redirect(): WebResponseBuilder
    {
        return $this;
    }
    public function replyMessage(string $message): static
    {
        $this->webResponse->setReplyMessage($message);
        return $this;
    }

    public function replyTitle(string $title): static
    {
        $this->webResponse->setReplyTitle($title);
        return $this;
    }


    public function replyType(string $type): static
    {
        $this->webResponse->setReplyType($type);
        return $this;

    }

    public function setData(mixed $data): static
    {
        $this->webResponse->setData($data);
        return $this;
    }

    public function toRoute(string|Closure $route)
    {
        $this->webResponse->setRoute($route);
        return $this;
    }

    public function byResult(Collection | ServiceResult $result ,$successRoute = null , $failedRoute = null ,  $successMessage = null , ?string $failedMessage = null): static
    {
        $this->webResponse->setResult($result , $successRoute , $failedRoute , $successMessage , $failedMessage);
        return $this;
    }


    public function routeParams(mixed $params ): static
    {
        $this->webResponse->setRouteParams($params);
        return $this;
    }

    public function go(){
        return $this->webResponse->redirect();
    }


}
