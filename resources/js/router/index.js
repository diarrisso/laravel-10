
import { createRouter, createWebHistory} from "vue-router";

import CustomerIndex from "../components/CustomerIndex";

    const routes = [
        {
            path: '/dashboard',
            name: '',
            component: CustomerIndex
        }
    ];

    export default createRouter({
        history: createWebHistory(),
        routes
    });
