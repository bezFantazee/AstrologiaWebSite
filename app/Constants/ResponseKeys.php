<?php
declare(strict_types=1);

namespace App\Constants;

final class ResponseKeys
{
    public const SUCCESS = 'success';
    public const ERROR = 'error';
    public const DATA = 'data';

    public const USER_ID = 'user_id';
    public const AXIS_ID = 'axis_id';
    public const BIRTH_DATETIME = 'birth_datetime';
    public const NEED_CONFIRM = 'need_confirm';
    public const AUTH_REQUIRED = 'auth_required';
    public const IS_LOGGED_IN = 'is_logged_in';
    public const SOUTHSIGN = 'southSign';
    public const NORTHSIGN = 'northSign';
}