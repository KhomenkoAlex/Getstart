/**
 * Copyright © 2022 Amazon. All rights reserved.
 */
var config = {
    map: {
        '*':{
            'add-store':'Amazonfulfillment_AmazonMCF/js/add-store',
            'settings':'Amazonfulfillment_AmazonMCF/js/settings'
        }
    },
    shim:{
        'add-store':{
             deps: ['jquery']
        },
        'settings':{
            deps: ['jquery']
       },
    }
};

