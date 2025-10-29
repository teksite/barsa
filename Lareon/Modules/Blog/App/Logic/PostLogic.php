<?php

namespace Lareon\Modules\Blog\App\Logic;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Lareon\CMS\App\Enums\ActionTypesEnum;
use Lareon\CMS\App\Events\CreateOrUpdateInstanceEvent;
use Lareon\Modules\Blog\App\Models\Post;
use Teksite\Extralaravel\Traits\TrashMethods;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class PostLogic
{
    use TrashMethods;

    public function get(mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(Post::class, ['title'], ...$fetchData);
        });
    }

    public function register(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $post = Post::query()->create(Arr::except($inputs, ['tag', 'meta', 'seo']));
            $post->categories()->attach($inputs['categories']);
            $post->assignTags($inputs['tags'] ?? null);
            $post->saveSeo($inputs['seo'] ?? []);

            event(new CreateOrUpdateInstanceEvent($post, $inputs, ActionTypesEnum::NEW));

            return $post;
        });
    }

    public function change(array $inputs, Post $post)
    {

        return app(ServiceWrapper::class)(function () use ($inputs, $post) {

            $newPostData = Arr::except($inputs, ['changeTimestamp', 'categories', 'tags', 'seo', 'metaFile']);
            !isset($inputs['changeTimestamp']) ?
                DB::table('blog_posts')->where('id', $post->id)->update($newPostData) :
                $post->update($newPostData);

//TODO :: add file to download as model and migration and uncomment in posts.show
            $post->categories()->sync($inputs['categories']);
            $post->assignTags($inputs['tags'] ?? null);
            $post->saveSeo($inputs['seo'] ?? []);

            event(new CreateOrUpdateInstanceEvent($post, $inputs, ActionTypesEnum::CHANGE));

            return $post;
        });
    }

    public function delete(Post $post)
    {
        return app(ServiceWrapper::class)(function () use ($post) {
            $post->deactiveSeo();
            event(new CreateOrUpdateInstanceEvent($post, [], ActionTypesEnum::DELETE));
            $post->delete();

        });
    }

    protected function getModelClass(): string
    {
        return Post::class;
    }


}

