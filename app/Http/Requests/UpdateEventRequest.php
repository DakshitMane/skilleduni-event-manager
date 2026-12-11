<?php

namespace App\Http\Requests;

/**
 * Validates the payload used when updating an existing event.
 *
 * Shares the rule set with the store request; only the presence of the model
 * differs, which the parent already handles generically.
 */
class UpdateEventRequest extends StoreEventRequest
{
    //
}
