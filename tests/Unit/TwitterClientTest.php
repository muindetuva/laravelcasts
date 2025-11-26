<?php

use Abraham\TwitterOAuth\TwitterOAuth;
use App\Services\Twitter\TwitterClient;

it('calls oauth client for a tweet', function () {
    $mock = mock(TwitterOAuth::class)
        ->shouldReceive('post')
        ->withArgs(['tweets', ['status' => 'My tweet message']])
        ->andReturn(['status' => 'My tweet message'])
        ->getMock();

    // Act
    $twitterClient = (new TwitterClient($mock));

    // Assert
    expect($twitterClient->tweet('My tweet message'))
        ->toEqual(['status' => 'My tweet message']);
});
