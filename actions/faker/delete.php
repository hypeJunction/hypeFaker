<?php

set_time_limit(0);

$fake_count = elgg_call(ELGG_SHOW_DISABLED_ENTITIES | ELGG_IGNORE_ACCESS, function () {
    $data = new ElggBatch('elgg_get_entities', array('types' => 'user', 'limit' => 0, 'metadata_names' => '__faker'));
    $data->setIncrementOffset(false);
    foreach ($data as $d) {
        $d->delete(true);
    }
    return elgg_get_entities(array('metadata_names' => '__faker', 'count' => true));
});
if (!$fake_count) {
    elgg_register_success_message(elgg_echo('faker:delete:success'));
} else {
    elgg_register_error_message(elgg_echo('faker:delete:error', $fake_count));
}
