/**
 * Copyright © 2022 Amazon. All rights reserved.
 */
define(
    [],
    function () {
        'use strict';
        return {
            getRules: function() {
                return {
                    'postcode': {
                        'required': true
                    }
                };
            }
        };
    }
)
