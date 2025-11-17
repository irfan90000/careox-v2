<template>
    <admin-layout>
        <div class="col-12 px-0">
            <div class="col form-group p-0">
                <inertia-link :href="route('deals.create')" class="btn btn-primary" data-repeater-create="">
                    Add Deal
                </inertia-link>
            </div>
        </div>
        <div class="row pb-3" id="table-hover-row">
            <div class="col-12">
                <div class="card-one py-0 my-0 bg-white">
                    <div class="card-content">
                        <div data-repeater-list="group-a">
                            <div>
                                <div class="top d-flex flex-wrap">
                                    <div class="action-filters flex-grow-1">
                                        <div id="DataTables_Table_0_filter" class="dataTables_filter">
                                            <div class="input-group form-group d-flex position-relative mt-1 px-2 pr-md-0">
                                                <input type="text" class="form-control border-light-gray btn-height"
                                                       placeholder="Search..."
                                                       aria-label="Search"
                                                       aria-describedby="basic-addon2" v-model="query.query"
                                                       @change="search">
                                                <div class="input-group-append">
                                                    <button class="input-group-text search-btn" @change="search">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23"
                                                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                             stroke-width="2" stroke-linecap="round"
                                                             stroke-linejoin="round"
                                                             class="feather feather-search feather-16 pb-0 mb-0 mt-0">
                                                            <circle cx="11" cy="11" r="8"></circle>
                                                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                                        </svg>
                                                    </button>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="actions action-btns d-flex align-items-center sort-dropdown pl-1">
                                        <div class="dropdown md:w-1/2 sm:w-1 pr-1 filter-dropdown">
                                            <button aria-expanded="false" aria-haspopup="true"
                                                    class="btn border dropdown-toggle w-100" data-toggle="dropdown"
                                                    type="button">
                                                Filter
                                            </button>
                                            <div aria-labelledby=""
                                                 class="dropdown-menu dropdown-menu-right py-0 my-0 custom-dropdown"
                                                 @click="stopPropagation">
                                                <div class="col-12 pl-2 pt-1">
                                                    <div class="d-inline-flex w-100">
                                                        <h6 class="py-0 my-0">Status</h6>
                                                        <span class="primary pl-20 ml-2 pointer"
                                                              @click="resetFilter">Reset</span>
                                                    </div>
                                                    <div class="align-items-center text-base pt-1">
                                                        <p class="tag">
                                                            <input id="gogroopie" v-model="query.gogroopie" name="gogroopie"
                                                                   type="checkbox">
                                                            <label class="pl-1 py-0 my-0" for="gogroopie">Gogroopie</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input id="groupon" v-model="query.groupon" name="groupon"
                                                                   type="checkbox">
                                                            <label
                                                                class="pl-1 py-0 my-0" for="groupon">Groupon</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input id="wowcher" v-model="query.wowcher"
                                                                   name="wowcher"
                                                                   type="checkbox">
                                                            <label
                                                                class="pl-1 py-0 my-0"
                                                                for="wowcher">Wowcher</label>
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="dropdown-divider py-0 my-0"></div>
                                                <div class="col-12 pl-2">
                                                    <p class="pt-1">
                                                        <button id="asc"
                                                                class=" btn btn-sm btn-primary font-small font-weight-normal stock-order"
                                                                type="button"
                                                                @click="filter">
                                                            Filter
                                                        </button>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="dropdown w-100 pr-2 sort-dropdown2">
                                            <button class="btn border dropdown-toggle w-100" type="button"
                                                    data-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="false">
                                                Sort
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right py-0 my-0 custom-dropdown"
                                                 aria-labelledby="" @click="stopPropagation">

                                                <div class="col-12 pl-2 pt-1">
                                                    <div class="d-inline-flex w-100">
                                                        <h6 class="py-0 my-0">Sort</h6>
                                                        <span class="primary pl-20 ml-2 pointer" @click="resetSort">Reset</span>
                                                    </div>
                                                    <div class="align-items-center text-base pt-1">
                                                        <p class="tag">
                                                            <input type="checkbox" name="channel_name" id="channel_name"
                                                                   v-model="query.channel_name">
                                                            <label
                                                                class="pl-1 py-0 my-0" for="channel_name">Channel
                                                                Name</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="deal_number"
                                                                   id="deal_number"
                                                                   v-model="query.deal_number">
                                                            <label class="pl-1 py-0 my-0" for="deal_number">Deal
                                                                Number</label>
                                                        </p>

                                                        <p class="tag">
                                                            <input type="checkbox" name="signed_by_supplier_name"
                                                                   id="signed_by_supplier_name"
                                                                   v-model="query.signed_by_supplier_name">
                                                            <label class="pl-1 py-0 my-0" for="signed_by_supplier_name">Supplier Name</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="signed_by_customer_name"
                                                                   id="signed_by_customer_name"
                                                                   v-model="query.signed_by_customer_name">
                                                            <label class="pl-1 py-0 my-0" for="signed_by_customer_name">Customer name</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input type="checkbox" name="deal_type"
                                                                   id="deal_type"
                                                                   v-model="query.deal_type">
                                                            <label class="pl-1 py-0 my-0" for="deal_type">Deal Type</label>
                                                        </p>

                                                    </div>
                                                </div>
                                                <div class="dropdown-divider py-0 my-0"></div>
                                                <div class="col-12 pl-2 d-inline-flex">
                                                    <p class="pt-1">
                                                        <button type="button" id="asce" @click="sort('asc')"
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
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="card-content">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                <tr>
                                    <th class="supplier-name">deal#</th>
                                    <th class="">channel</th>
                                    <!--                                    <th class="text-center">Product</th>-->
                                    <th class="text-left">Deal Type</th>
                                    <th class="text-left">Supplier Name</th>
                                    <th class="text-left">Customer Name</th>
                                    <th class="text-right"></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="deal in deals.data">
                                    <td class="text-truncate" v-if="deal.deal_number">
                                         <span data-placement="bottom" :data-toggle="deal.id"
                                               @click="showTooltip(deal.id)" data-container="body"
                                               type="button" data-html="true" href="#" id="login">
                                            <span class="underline-dotted border-gray">
                                                {{ deal.deal_number }}
                                            </span>
                                        </span>
                                        <div class="container">
                                            <div :id="'popover-content-'+deal.id" class="d-none">
                                                <div class="row custom-popover popover-max">
                                                    <div class="col-12 px-2">
                                                        <span class="font-weight-bold h5 mb-1 small">
                                                            Contract Date
                                                        </span>
                                                        <p class="py-0 mb-0 small">
                                                            {{ deal.contract_signed_at ?
                                                            formatDate(deal.contract_signed_at) : '' }}
                                                        </p>
                                                    </div>
                                                    <div class="col-12 px-2">
                                                        <span class="font-weight-bold h5 mb-1 small">
                                                            Total Orders
                                                        </span>
                                                        <p class="py-0 mb-0 small">
                                                            {{ deal.order_count }}
                                                        </p>
                                                    </div>
<!--                                                    <div class="col-12 px-2">-->
<!--                                                        &lt;!&ndash; <span class="font-weight-bold h5 mb-1 small">-->
<!--                                                            Total QTY-->
<!--                                                        </span> &ndash;&gt;-->
<!--                                                        <p class="py-0 mb-0 small" v-if="deal.orders.length>0">-->
<!--                                                            {{ SumQty(deal.orders) }}-->
<!--                                                        </p>-->
<!--                                                    </div>-->
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="py-0 my-0" @mouseover="hideTooltip(deal.id)">
                                        {{ deal.channel_name }}
                                    </td>

                                    <td class="py-0 my-0" @mouseover="hideTooltip(deal.id)">
                                        {{ deal.deal_type }}
                                    </td>

                                    <td class="py-0 my-0" @mouseover="hideTooltip(deal.id)">
                                        {{ deal.signed_by_supplier_name }}
                                    </td>

                                    <td class="py-0 my-0" @mouseover="hideTooltip(deal.id)">
                                        {{ deal.signed_by_customer_name }}
                                    </td>
                                    <td class="text-right py-0 my-0">
                                        <span class="d-inline-flex align-items-center">
                                            <inertia-link :href="route('deals.show', deal.deal_number)">
                                                <span class="badge-circle badge-circle-light-secondary action">
                                                    <i class="bx bxs-show font-medium-1 align-items-center text-center"></i>
                                                </span>
                                            </inertia-link>
                                            <inertia-link :href="route('deals.edit',deal.id)">
                                                <span class="badge-circle badge-circle-light-secondary  action">
                                                    <i class="bx bx-edit font-medium-1 align-items-center text-left"></i>
                                                </span>
                                            </inertia-link>
                                            <button v-on:click="confirmDelete(deal.id)">
                                                <span class="badge-circle badge-circle-light-secondary ml-1/6">
                                                    <i class="bx bx-trash font-medium-1 text-left"></i>
                                                </span>
                                            </button>
                                        </span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <ConfirmatiomModal v-if="sweetAlert" :sweetAlert="sweetAlert" @clicked="Clicked"
                               @deleteitem="deleteItem"></ConfirmatiomModal>
            <div class="col-12 ">
                <pagination :links="deals.links" class="float-right"></pagination>
            </div>
        </div>
    </admin-layout>
</template>

<script>

import moment from 'moment';
import AdminLayout from "../../Layouts/AdminLayout";
import Button from "../../Jetstream/Button"
import Pagination from "../../admin/Pagination";
import ConfirmatiomModal from "../SweetAlert/ConfirmatiomModal";
export default {

        name: "index",
        props: ['deals', 'params', 'salesChannel'],

        components: {
            Button,
            AdminLayout,
            Pagination,
            ConfirmatiomModal,
        },

        data() {
            return {
                query: {
                    query: '',
                    id: false,
                    name: false,
                    product: false,
                    enable: false,
                    disable: false,
                    direction: null
                },
                sweetAlert: false,
                itemId: '',
                searchItem: false,
                id: null,
            }
        },
        beforeMount() {
            jQuery.noConflict();
            document.title = process.env.MIX_APP_NAME + " - Deals"
        },
        mounted() {
            if (this.params) {
                let params = Object.keys(this.params);
                for (let i of params) {
                    Object.assign(this.query, {[i]: this.params[i]});
                }
            }
        },
        methods: {
            SumQty(items) {
                let sum = 0;
                items.forEach(function (item) {
                    let calculation = item.quantity;
                    sum += calculation;
                });
                console.log(sum, 'orderSum');
                return sum;
            },

            resetQuery() {
                this.query = {}
                this.loadData()
            },

            Clicked() {
                this.sweetAlert = false
            },
            deleteItem() {
                this.sweetAlert = false
                this.$inertia.delete(`/erp/deals/${this.itemId}`)
            },
            confirmDelete(id) {
                this.sweetAlert = true;
                this.itemId = id;
            },
            stopPropagation(e) {
                e.stopPropagation();
            },
            resetSort(e) {
                this.query = {};
                this.query.direction = '';
                this.query.id = '';
                this.query.name = '';
                this.query.enable = '';
                this.query.disable = '';
                this.loadData();
            },
            resetFilter() {
                this.query = {};
                this.query.direction = '';
                this.query.id = '';
                this.query.name = '';
                this.query.enable = '';
                this.query.disable = '';
                this.loadData();
            },
            search() {
                this.searchItem = true;
                this.loadData()
            },
            filter() {
                this.loadData();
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
                this.$inertia.visit(route('deals.index'), {
                    method: 'get',
                    data: {
                        ...query
                    }
                })
            },
            showTooltip(id) {
                if (this.id == null) {
                    this.id = id;
                    $("[data-toggle=" + id + "]").popover({
                        html: true,
                        content: function () {
                            return $('#popover-content-' + id).html();
                        }
                    });
                    $("[data-toggle=" + id + "]").popover('show')
                } else if (this.id == id) {
                    $("[data-toggle=" + this.id + "]").popover('dispose');
                    this.id = null;
                } else {
                    $("[data-toggle=" + this.id + "]").popover('dispose');
                    this.id = id;
                    $("[data-toggle=" + id + "]").popover({
                        html: true,
                        content: function () {
                            return $('#popover-content-' + id).html();
                        }
                    });
                    $("[data-toggle=" + id + "]").popover('show')
                }
            },
            hideTooltip(id) {
                $("[data-toggle=" + this.id + "]").popover('dispose');
                this.id = null;
            },
            formatDate(date) {
                return moment(date).format('DD/MM/YYYY')
            },
        }
    }
</script>

<style scoped>

    .action {
        margin-right: 4px !important;
        margin-top: 10px !important;
        margin-bottom: 10px !important;
    }

    .card {
        border: 1px solid #d2d6dc;
        border-radius: 0px !important;
    }

    .card-one {
        border: 1px solid #d2d6dc;
        border-bottom: 0px;
    }

    table thead th {
        vertical-align: bottom;
        border-bottom: 1px solid #d2d6dc;
    }


    @media (max-width: 575.98px) {

        .filter-dropdown {
            width: 100% !important;
            padding-right: 0px !important;
            padding-left: 11px !important;
        }

        .sort-dropdown {
            width: 100% !important;
            padding-left: 11px !important;
            padding-right: 0px !important;
            padding-top: 15px !important;
        }
    }
</style>
