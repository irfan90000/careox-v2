<template>
    <admin-layout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard
            </h2>
        </template>

        <div class="py-1">
            <div class="my-auto mx-auto sm:px-0 lg:px-0">
                <div v-if="is_super" class="">
                    <img alt="" class="mx-auto d-block" src="/dashboardImage.png">
                </div>
                <div v-if="is_admin" class="">
                    <img alt="" class="mx-auto d-block" src="/adminboardImage.png">
                </div>
                <div v-if="is_owner" class="">
                    <img alt="" class="mx-auto d-block" src="/ownerdashboardImage.png">
                </div>
                <div v-if="is_billing" class="">
                    <img alt="" class="mx-auto d-block" src="/billingdashboardImage.png">
                </div>
                <div v-if="is_user" class="">
                    <img alt="" class="mx-auto d-block" src="/userboardImage.png">
                </div>
                <div v-if="super_user" class="">
                    <img alt="" class="mx-auto d-block" src="/dashboardImage.png">
                </div>
                <div v-if="erp_owner" class="">
                    <img alt="" class="mx-auto d-block" src="/Welcome -to-ERP-Owner_04.png">
                </div>
                <div v-if="erp_admin" class="">
                    <img alt="" class="mx-auto d-block" src="/Welcome -to-ERP-Admin_02.png">
                </div>
                <div v-if="erp_finance" class="">
                    <img alt="" class="mx-auto d-block" src="/Welcome -to-ERP-Finance_02.png">
                </div>
                <div v-if="erp_deliveries" class="">
                    <img alt="" class="mx-auto d-block" src="/Welcome -to-ERP-Deliveries_01.png">
                </div>
                <div v-if="erp_hr" class="">
                    <img alt="" class="mx-auto d-block" src="/Welcome -to-ERP-HR_05.png">
                </div>
                <div v-if="erp_csr" class="">
                    <img alt="" class="mx-auto d-block" src="/Welcome -to-ERP-CSR_05.png">
                </div>
                <div v-if="erp_csr_admin" class="">
                    <img alt="" class="mx-auto d-block" src="/Welcome -to-ERP-Csr-Amin_10.png">
                </div>
                <div v-if="erp_scm" class="">
                    <img alt="" class="mx-auto d-block" src="/Welcome -to-ERP-Scm_11.png">
                </div>
                <div v-if="fulfilment_owner" class="">
                    <img alt="" class="mx-auto d-block" src="/Welcome -to-Fulfilment-Owner_09.png">
                </div>
                <div v-if="fulfilment_admin" class="">
                    <img alt="" class="mx-auto d-block" src="/Welcome -to-Fulfilment-Admin_09.png">
                </div>
                <div v-if="fulfilment_manager" class="">
                    <img alt="" class="mx-auto d-block" src="/Welcome -to-Fulfilment-Manager_08.png">
                </div>
                <div v-if="fulfilment_user" class="">
                    <img alt="" class="mx-auto d-block" src="/Welcome -to-Fulfilment-User_06.png">
                </div>
                <div v-if="fulfilment_hr" class="">
                    <img alt="" class="mx-auto d-block" src="/Welcome -to-Fulfilment-HR_06.png">
                </div>
                <div v-if="fulfilment_csr" class="">
                    <img alt="" class="mx-auto d-block" src="/Welcome -to-Fulfilment-CSR_10.png">
                </div>
                <div v-if="fulfilment_finance" class="">
                    <img alt="" class="mx-auto d-block" src="/Welcome -to-Fulfilment-Finance_07.png">
                </div>
            </div>
        </div>


        <div class="card text-gray mb-3 shadow-lg bg-white rounded ex3"
             style="max-width: 23rem; border-radius: 18px; margin-left: 14%">
            <div class="row">
                <div class="col-sm-5 mx-1 my-1">
                    <H5 style="font-weight: bold">Stock</H5>
                </div>
                <div class="header-drop col-sm-6">
                    <div class="btn-group">
                        <i class="bx bx-dots-vertical-rounded" data-toggle="dropdown" aria-haspopup="true"
                           aria-expanded="false"></i>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                            <a :href="route('stock.csv.download', form.date)">
                                <i class="bx bxs-file-export font-medium-1 align-items-center mx-1 d-inline"></i>
                                <p class="ml-1 small action-text mb-0 d-inline download">Download</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6 ml-1">
                    <input v-model="form.date" type="date" id="from" class="form-control" name="from"
                           @change="dateChange">
                </div>
                <div class="col-sm-5 pl-0">
                    <div class="dropdown w-100 sort-dropdown offset-sm-1 mx-0">
                        <button aria-expanded="false" aria-haspopup="true" class="btn border dropdown-toggle w-100 pl-0"
                                data-toggle="dropdown" type="button">
                            Sort
                        </button>
                        <div class="dropdown-menu dropdown-menu-right py-0 my-0 custom-dropdown" aria-labelledby=""
                             @click="stopPropagation">
                            <div class="col-12 pl-2 pt-1">
                                <div class="d-inline-flex w-100">
                                    <h6 class="py-0 my-0">Sort</h6>
                                    <span class="primary pl-20 ml-2 pointer" @click="resetSort">Reset</span>
                                </div>
                                <div class="align-items-center text-base pt-1">
                                    <p class="tag">
                                        <input type="checkbox" name="product_id" id="product_id"
                                               v-model="query.product_id">
                                        <label class="pl-1 py-0 my-0" for="product_id">Name</label>
                                    </p>
                                </div>
                                <div class="align-items-center text-base">
                                    <p class="tag">
                                        <input type="checkbox" name="sku" id="sku"
                                               v-model="query.sku">
                                        <label class="pl-1 py-0 my-0" for="sku">Sku</label>
                                    </p>
                                </div>
                                <div class="align-items-center text-base">
                                    <p class="tag">
                                        <input type="checkbox" name="quantity" id="quantity" v-model="query.quantity">
                                        <label class="pl-1 py-0 my-0" for="quantity">Quantity</label>
                                    </p>
                                </div>
                            </div>
                            <div class="dropdown-divider py-0 my-0"></div>
                            <div class="col-12 pl-2 d-inline-flex">
                                <p class="pt-1">
                                    <button type="button" id="asc" @click="sort('asc')"
                                            class=" btn btn-sm btn-primary font-small font-weight-normal stock-order">
                                        Asc
                                    </button>
                                </p>
                                <p class="pt-1 pl-3">
                                    <button type="button" id="desc" @click="sort('desc')"
                                            class=" btn btn-sm btn-light-secondary font-small font-weight-normal stock-order">
                                        Desc
                                    </button>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <h5 class="mx-1 my-1">Current Levels</h5>
            <div class="col-12 mb-1">
                <div class="row" style="padding: 0px 0px">
                    <div class="progress col-md-12" id="progressBar">
                    </div>
                </div>
            </div>
            <!--            <div class="section" style="height: 150px; overflow-y: auto; overflow-x:hidden">-->
            <div class="section" id="section1">
                <div class="row" v-for="productStock in productStocks">
                    <div class="col-sm-6 d-flex ml-1">
                        <div class="">
                            <img alt="" class="rounded-circle"
                                 v-bind:style="{ 'border-color': colors[productStock.product.name] }"
                                 :src="'/' + productStock.product.image" style="height: 40px; width: 40px">
                        </div>
                        <div class="py-0 px-1">
                        <span class="">
                            <p class="mb-0 product-name">{{ productStock.product.name }}</p>
                            <p class="product-sku" style="font-size: 10px; color:#D7D7D7">{{
                                    productStock.product.sku
                                }}</p>
                        </span>
                        </div>
                    </div>
                    <div class="col-sm-5">
                        <p class="pl-5" style="float: right">{{ productStock.quantity }}</p>
                    </div>
                </div>
            </div>

        </div>
    </admin-layout>
</template>

<script>
import AppLayout from './../Layouts/AppLayout'
import Welcome from './../Jetstream/Welcome'
import AdminLayout from "../Layouts/AdminLayout";
import Pagination from "../admin/Pagination";
import {useForm} from "@inertiajs/inertia-vue3";
import {forEach} from "lodash/fp/_util";

export default {
    name: 'Dashboard',
    props: ['productStocks', 'colors', 'currentDate', 'totalQuantity'],
    components: {
        AdminLayout,
        AppLayout,
        Welcome,
        Pagination
    },

    setup() {
        const form = useForm({
            date: ""
        });

        return {form};
    },
    data() {
        return {
            query: {
                query: '',
                id: false,
                product_id: false,
                sku: false,
                quantity: false,
                enable: false,
                disable: false,
                direction: null
            },
            is_super: false,
            is_admin: false,
            is_owner: false,
            is_billing: false,
            is_user: false,
            super_user: false,
            erp_owner: false,
            erp_admin: false,
            erp_finance: false,
            erp_deliveries: false,
            erp_hr: false,
            erp_csr: false,
            erp_csr_admin: false,
            erp_scm: false,
            fulfilment_owner: false,
            fulfilment_admin: false,
            fulfilment_manager: false,
            fulfilment_user: false,
            fulfilment_hr: false,
            fulfilment_csr: false,
            fulfilment_finance: false,
            searchItem: false,
            progressWidth: 0,
            date: null
        }
    },
    beforeMount() {
        this.form.date = this.currentDate
        if (this.$page.props.auth.userRole) {
            if (this.$page.props.auth.userRole.slug == 'super_user') {
                this.super_user = true
            }
            if (this.$page.props.auth.userRole.slug == 'erp_owner') {
                this.erp_owner = true
            }
            if (this.$page.props.auth.userRole.slug == 'erp_admin') {
                this.erp_admin = true
            }
            if (this.$page.props.auth.userRole.slug == 'erp_finance') {
                this.erp_finance = true
            }
            if (this.$page.props.auth.userRole.slug == 'erp_deliveries') {
                this.erp_deliveries = true
            }
            if (this.$page.props.auth.userRole.slug == 'erp_hr') {
                this.erp_hr = true
            }
            if (this.$page.props.auth.userRole.slug == 'erp_csr') {
                this.erp_csr = true
            }
            if (this.$page.props.auth.userRole.slug == 'erp_csr_admin') {
                this.erp_csr_admin = true
            }
            if (this.$page.props.auth.userRole.slug == 'erp_scm') {
                this.erp_scm = true
            }
            if (this.$page.props.auth.userRole.slug == 'fulfilment_owner') {
                this.fulfilment_owner = true
            }
            if (this.$page.props.auth.userRole.slug == 'fulfilment_admin') {
                this.fulfilment_admin = true
            }
            if (this.$page.props.auth.userRole.slug == 'fulfilment_manager') {
                this.fulfilment_manager = true
            }
            if (this.$page.props.auth.userRole.slug == 'fulfilment_user') {
                this.fulfilment_user = true
            }
            if (this.$page.props.auth.userRole.slug == 'fulfilment_finance') {
                this.fulfilment_finance = true
            }
            if (this.$page.props.auth.userRole.slug == 'fulfilment_hr') {
                this.fulfilment_hr = true
            }
            if (this.$page.props.auth.userRole.slug == 'fulfilment_csr') {
                this.fulfilment_csr = true
            }
        }

    },
    mounted() {
        this.date = this.form.date;
        var width = document.getElementById('progressBar').getBoundingClientRect().width;
        var totalQuantity = this.totalQuantity;
        var colors = this.colors;
        var div = '';
        this.productStocks.forEach(function (productStock) {
            div = div.concat(` <div class="progress-bar" role="progressbar" style="width: ${(productStock.quantity / totalQuantity) * width}px; background: ${colors[productStock.product.name]}; border-radius: 0px" :value="${productStock.quantity}" data-toggle="tooltip" data-placement="right" title="${productStock.product.name + '      ' + productStock.quantity}" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100">
</div>`)

        });
        document.getElementById('progressBar').insertAdjacentHTML(
            'afterbegin',
            ` ${div} `
        );
    },
    methods: {
        resetSort(e) {
            this.query = {};
            this.query.direction = '';
            this.query.id = '';
            this.query.product_id = '';
            this.query.quantity = '';
            this.loadData();
        },

        stopPropagation(e) {
            e.stopPropagation();
        },

        search() {
            this.searchItem = true;
            this.loadData()
        },

        sort(direction) {
            this.query.direction = direction;
            this.loadData();
        },

        loadData() {
            let query = {};
            for (let item in this.query) {
                if (this.query[item]) {
                    Object.assign(query, {[item]: this.query[item]})
                }
            }
            axios.get("dashboard", {
                params: {
                    requestType: 'sortAxios',
                    date: this.form.date,
                    ...query
                }
            }).then((response) => {
                if (response.data[0].length > 0) {
                    var width = document.getElementById('progressBar').getBoundingClientRect().width;
                    var totalQuantity = this.totalQuantity;
                    var colors = this.colors;
                    var div = '';
                    var div2 = '';
                    response.data[0].forEach(function (productStock) {

                        console.log(productStock, 'stock')
                        div = div.concat(` <div class="progress-bar" role="progressbar" style="width: ${(productStock.quantity / response.data[2]) * width}px; background: ${colors[productStock.product.name]}; border-radius: 0px" :value="${productStock.quantity}" data-toggle="tooltip" data-placement="right" title="${productStock.product.name + '      ' + productStock.quantity}" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"></div>`)
                        console.log(div, 'div')
                    });
                    document.getElementById('progressBar').textContent = "";
                    document.getElementById('progressBar').insertAdjacentHTML(
                        'afterbegin',
                        ` ${div} `
                    );

                    response.data[0].forEach(function (productStock) {
                        div2 = div2.concat(`<div class="row">
                                        <div class="col-sm-6 d-flex ml-1">
                                            <div class="">
                                                <img alt="" class="rounded-circle"
                                                 style="height: 40px; width: 40px;border: 3px solid ${colors[productStock.product.name]}; padding: 3px;"
                                                       src="${productStock.product.image}">
                                            </div>
                                            <div class="py-0 px-1">
                                                <span class="">
                                                    <p class="mb-0 product-name" style="white-space: nowrap;width: 90px;overflow: hidden;text-overflow: ellipsis;">${productStock.product.name}</p>
                                                    <p class="product-sku" style="font-size: 10px; color:#D7D7D7;white-space: nowrap;width: 90px;overflow: hidden;text-overflow: ellipsis;">${productStock.product.sku}</p>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-sm-5">
                                            <p class="pl-5" style="float: right">${productStock.quantity}</p>
                                        </div>
                        </div>`)
                        });

                        document.getElementById('section1').textContent = "";
                        document.getElementById('section1').insertAdjacentHTML(
                            'afterbegin',
                            `${div2}`
                        );
                    }
                });
        },
        dateChange() {
            if (this.date !== this.form.date) {
                axios.post("date-picker", {
                    params: {
                        date: this.form.date
                    }
                })
                    .then((response) => {
                        if (response.data[0].length > 0) {
                            var width = document.getElementById('progressBar').getBoundingClientRect().width;
                            var totalQuantity = this.totalQuantity;
                            var colors = this.colors;
                            var div = '';
                            var div2 = '';
                            // div2 = div2.concat(``);
                            response.data[0].forEach(function (productStock) {
                                div = div.concat(` <div class="progress-bar" role="progressbar" style="width: ${(productStock.quantity / response.data[1]) * width}px; background: ${colors[productStock.product.name]}; border-radius: 0px" :value="${productStock.quantity}" data-toggle="tooltip" data-placement="right" title="${productStock.product.name + '      ' + productStock.quantity}" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"></div>`)
                            });
                            document.getElementById('progressBar').textContent = "";
                            document.getElementById('progressBar').insertAdjacentHTML(
                                'afterbegin',
                                ` ${div} `
                            );

                            response.data[0].forEach(function (productStock) {
                                div2 = div2.concat(`<div class="row">
                                        <div class="col-sm-6 d-flex ml-1">
                                            <div class="">
                                                <img alt="" class="rounded-circle"
                                                 style="height: 40px; width: 40px;border: 3px solid ${colors[productStock.product.name]}; padding: 3px;"
                                                       src="${productStock.product.image}">
                                            </div>
                                            <div class="py-0 px-1">
                                                <span class="">
                                                    <p class="mb-0 product-name" style="white-space: nowrap;width: 90px;overflow: hidden;text-overflow: ellipsis;">${productStock.product.name}</p>
                                                    <p class="product-sku" style="font-size: 10px; color:#D7D7D7;white-space: nowrap;width: 90px;overflow: hidden;text-overflow: ellipsis;">${productStock.product.sku}</p>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-sm-5">
                                            <p class="pl-5" style="float: right">${productStock.quantity}</p>
                                        </div>
                                    </div>`)
                            });

                            document.getElementById('section1').textContent = "";
                            document.getElementById('section1').insertAdjacentHTML(
                                'afterbegin',
                                `${div2}`
                            );
                        } else {
                            document.getElementById('progressBar').textContent = "";
                            document.getElementById('section1').textContent = ""
                        }
                    });
            }
        },
    }
}
</script>

<style scoped>
.card {
    border-radius: 4px !important;
}

.header-drop {
    padding-left: 138px;
    padding-top: 18px;
}

.rounded-circle {
    border: 3px solid;
    padding: 3px;
}

.download {
    font-size: small;
    color: gray;

}

.dropdown .dropdown-toggle::after, .dropup .dropdown-toggle::after, .dropright .dropdown-toggle::after, .dropleft .dropdown-toggle::after {
    border: none !important;
    font-family: "boxicons";
    content: "\EA17" !important;
    position: relative;
    top: 1px;
    right: 0px;
    left: 2.714rem;
    padding: 0;
    margin: 0;
    vertical-align: 0;
}

.progress {
    background-color: #FFFFFF;
}

.product-name {
    white-space: nowrap;
    width: 90px;
    overflow: hidden;
    text-overflow: ellipsis;
}

.product-sku {
    white-space: nowrap;
    width: 90px;
    overflow: hidden;
    text-overflow: ellipsis;
}

.progress .progress-bar {
    /* border-radius: 1.28rem; */
    box-shadow: 0 2px 6px 0 rgb(90 141 238 / 60%);
}

.section {
    max-height: 285px;
    overflow-y: auto;
    overflow-x: hidden;
    direction: ltr;
    scrollbar-color: #d4aa70 #e4e4e4;
    scrollbar-width: thin;
}

.section::-webkit-scrollbar {
    width: 5px;
}

.section::-webkit-scrollbar-track {
    background-color: #e4e4e4;
    border-radius: 100px;
}

.section::-webkit-scrollbar-thumb {
    border-radius: 100px;
    background-image: linear-gradient(180deg, #C1C1C1 0%, #C1C1C1 99%);
    /*background-image: linear-gradient(180deg, #C1C1C1 0%);*/
    box-shadow: inset 2px 2px 5px 0 rgba(#fff, 0.5);
}
</style>
