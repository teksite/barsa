<?php

namespace Modules\Main\Services;

use Closure;
use Illuminate\Support\Collection;
use Modules\Main\Action\ServiceResult;

class WebResponse
{
    private ?string $message = null;
    private mixed $data = null;
    private string $type = 'success';
    private string|Closure|null $route = null;
    private  $successRoute = null;
    private  $failedRoute = null;
    private ?string $title = null;
    private mixed $params = null;
    private mixed $result = null;

    public function setReplyTitle(string $title): void
    {
        $this->title = $title;
    }

    public function setReplyMessage(string $message): void
    {
        $this->message = $message;
    }

    public function setReplyType(string $type): void
    {
        $this->type = $type;
    }

    public function setData(mixed $data): void
    {
        $this->data = $data;
    }

    public function setRouteParams(mixed $params = null): void
    {
        $this->params = $params;
    }
    public function setRoute(mixed $route = null): void
    {
        $this->route = $route;
    }
    public function setSuccessRoute(mixed $route = null): void
    {
        $this->successRoute = $route;
    }
    public function setFailedRoute(mixed $route = null): void
    {
        $this->failedRoute = $route;
    }


    public function setResult(Collection|ServiceResult  $result = null , $successRoute =null , $failedRoute =null , ?string $successMessage=null , ?string $failedMessage=null): void
    {
        $this->result = $result;
        if($result->result){
            $this->type = 'success';
            $this->message= $successMessage ?? __('messages.admin_process_succeeded');
            $this->route = $successRoute;
            $this->data =$result->data;
        }else{
            $this->type = 'error';
            $this->message= $failedMessage ?? __('messages.admin_job_failed');
            $this->route = $failedRoute;
            $this->data = $result->data;
        }
    }

    public function redirect()
    {
        $with = [];
        !is_null($this->title) && $with['title'] = $this->title;
        !is_null($this->message) && $with['message'] = $this->message;
        !is_null($this->type) && $with['type'] = $this->type;

        !is_null($this->data) && $with['data'] = $this->data;


        if ($this->route) {
            $redirect = redirect()->route($this->route, $this->params);
        } else {
            $redirect = back();
        }

        $redirect = count($with) ? $redirect->with(['reply' => $with]) : $redirect;

        return $redirect;
    }
}
