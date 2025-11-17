<template>
    <admin-layout>
        <!-- BEGIN: modal to create case -->
        <div id="addItem" aria-hidden="true" aria-labelledby="myModalLabel33" class="modal fade text-left" role="dialog"
             tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                <div class="modal-content modal1">
                    <div class="modal-header border-bottom-0 pb-0">
                        <h4 id="myModalLabel33" class="modal-title font-weight-bold"></h4>
                        <button aria-label="Close" class="close" data-dismiss="modal" type="button">
                            <i class="bx bx-x"></i>
                        </button>
                    </div>
                    <div class="modal-body mb-1 pt-0">
                        <div class="input-group form-group d-flex position-relative mt-1 px-2 pr-md-0 pl-md-0">
                            <input type="text" class="form-control border-light-gray btn-height" placeholder="Search..."
                                   aria-label="Search" aria-describedby="basic-addon2" v-model="form.searchWord"
                                   @change="searchCase">
                            <div class="input-group-append">
                                <button class="input-group-text search-btn" @click="searchCase">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                         stroke-linejoin="round"
                                         class="feather feather-search feather-16 pb-0 mb-0 mt-0">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div id="searchdiv2" v-if="this.searchCases.length<1">
                            <span class="badge-circle badge-circle-light-secondary action ml-auto mr-auto">
                                <i class="bx bx-sad font-medium-1 align-items-center mx-1"></i>
                            </span>
                            <p class="text-center">Email does not exist in our system!</p>
                        </div>
                        <button class="btn btn-primary mt-1 ml-2 mb-1" @click="saveCaseWithOutOrder"
                                v-if="this.searchCases.length<1">
                            Add case without order
                        </button>
                        <div class="card mt-2 mb-1" v-if="this.searchCases.length>0">
                            <div class="col-12 px-0">
                                <div class="col-12 px-0">
                                    <div class="card-content">
                                        <ul class="categories-list" v-for="order in searchCases">
                                            <li class="category">
                                                <h6>
                                                    {{ (order.customer.name ? order.customer.name : '') }},
                                                    <b>Email:</b>
                                                    {{ (order.customer.email ? order.customer.email : '') }},
                                                    <b>Phone:</b>
                                                    {{ (order.customer.phone ? order.customer.phone : '') }}
                                                </h6>
                                                <ul>
                                                    <li class="category">
                                                        <label>
                                                            <b>Adderess:</b>
                                                            {{
                                                                (order.shipping_address_1 ? ", " + order.shipping_address_1 : '') + (order.shipping_address_2 ? " , " + order.shipping_address_2 : '') + (order.billing_address_1_2 ? ", " + order.billing_address_1_2 : '') + (order.shipping_address_2 ? " , " + order.shipping_address_2 : '')
                                                            }}
                                                        </label>
                                                    </li>
                                                    <li class="category ml-5">
                                                        <label class="form-check-label" :for="order.id">
                                                            <b>Order: </b>{{ order.order_number }}
                                                        </label>
                                                        <input type="checkbox" @click='check_single(order.id)'
                                                               v-model="orderId" :id="order.id" :value="order.id">
                                                        <ul class="">
                                                            <li class="category" v-for="item in order.order_items">
                                                                <label class="form-check-label"
                                                                       :for="item.product.id"><b>Product
                                                                    Name: </b>{{ item.product.name }}</label>
                                                                <input type="checkbox" v-if="order.order_items.length>1"
                                                                       @click='check_prod(order.id, item.product.id)'
                                                                       v-model="productId" :id="item.product.id"
                                                                       :value="item.product.id">
                                                            </li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </div>
                                    <button class="btn btn-primary mt-1 ml-2 mb-1" @click="saveCase"
                                            v-if="this.orderId.length>0">
                                        Add
                                    </button>
                                    <button class="btn btn-primary mt-1 ml-2 mb-1" v-else disabled>Add</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END: modal to create case -->
        <!-- BEGIN: Fetch row -->
        <div class="col-12 px-0">
            <div class="col form-group p-0 text-right">
                <div class="card-header pb-0 mb-0 px-0">
                    <div class="header  mt-1" v-if="Object.keys(errors).length > 0">
                        <div class="alert bg-rgba-danger alert-dismissible mb-2 message" role="alert">
                            <div class="d-flex align-items-center" v-for="error in errors">
                                <i class="bx bx-error"></i>
                                <span><jet-input-error :message="error" class="mt-0 error "/></span>
                            </div>
                        </div>
                    </div>
                </div>
                <span class="btn btn-primary" data-repeater-create="" v-if="fetchActive" disabled="disabled">Fetch Emails</span>
                <span @click="chennalEmail" class="btn btn-primary" data-repeater-create="" v-else>Fetch Emails</span>
            </div>
        </div>
        <!-- END: Fetch row -->

        <!-- BEGIN: Content-->
        <div class="row pb-3 main-content" id="table-hover-row ">
            <div class="col-12">
                <div class="content-area-wrapper h-100 py-0 my-0 mx-0 px-0" style="overflow: scroll">
                    <!-- BEGIN: sidebar menu  -->
                    <div class="sidebar-left">
                        <div class="sidebar">
                            <div class="sidebar-content email-app-sidebar d-flex">
                                <div class="email-app-menu">
                                    <div class="form-group form-group-compose">
                                        <!-- compose button  -->
                                        <button type="button" class="btn btn-primary btn-block my-2 compose-btn"
                                                data-target="#emailComposeModal" data-toggle="modal">
                                            <i class="bx bx-plus"></i>
                                            Compose
                                        </button>
                                    </div>
                                    <div class="sidebar-menu-list mt-2">
                                        <div class="list-group list-group-messages">
                                            <span @click="loadEmail('Inbox')"
                                                  class="list-group-item pt-0 nav-item cursor-pointer"
                                                  :class="type == 'Inbox' ?'active':''"
                                                  id="inbox-menu">
                                                Inbox
                                                <span
                                                    :class="type == 'Inbox' ?'badge badge-light-primary badge-pill badge-round float-right mt-50':'badge badge-light-secondary badge-pill badge-round float-right mt-50'">
                                                    {{ count['inbox'] }}
                                                </span>
                                            </span>
                                            <span @click="loadEmail('Sent')"
                                                  class="list-group-item pt-0 cursor-pointer"
                                                  :class="type == 'Sent' ?'active':''">
                                                Sent
                                                <span
                                                    :class="type == 'Sent' ?'badge badge-light-primary badge-pill badge-round float-right mt-50':'badge badge-light-secondary badge-pill badge-round float-right mt-50'">
                                                     {{ count['sent'] }}
                                                </span>
                                           </span>
                                            <span @click="loadEmail('drafts')"
                                                  class="list-group-item pt-0 cursor-pointer"
                                                  :class="type == 'drafts' ?'active':''">
                                                Drafts
                                                <span
                                                    id="draftsFolderCount"
                                                    :class="type == 'drafts' ?'badge badge-light-primary badge-pill badge-round float-right mt-50':'badge badge-light-secondary badge-pill badge-round float-right mt-50'">
                                                     {{ count['drafts'] }}
                                                </span>
                                            </span>
                                            <span @click="loadEmail('Junk')"
                                                  class="list-group-item pt-0 cursor-pointer"
                                                  :class="type == 'Junk' ?'active':''">
                                                Junk
                                                <span
                                                    :class="type == 'Junk' ?'badge badge-light-primary badge-pill badge-round float-right mt-50':'badge badge-light-secondary badge-pill badge-round float-right mt-50'">
                                                     {{ count['junk'] }}
                                                </span>
                                            </span>
                                            <span @click="loadEmail('trash')"
                                                  class="list-group-item pt-0 cursor-pointer"
                                                  :class="type == 'trash' ?'active':''">
                                                Trash
                                                <span
                                                    :class="type == 'trash' ?'badge badge-light-primary badge-pill badge-round float-right mt-50':'badge badge-light-secondary badge-pill badge-round float-right mt-50'">
                                                   {{ count['trash'] }}
                                                </span>
                                            </span>
                                            <span @click="loadEmail('archive')"
                                                  class="list-group-item pt-0 cursor-pointer"
                                                  :class="type == 'archive' ?'active':''">
                                                Archive
                                                <span
                                                    :class="type == 'archive' ?'badge badge-light-primary badge-pill badge-round float-right mt-50':'badge badge-light-secondary badge-pill badge-round float-right mt-50'">
                                                    {{ count['archive'] }}
                                                </span>
                                            </span>
                                        </div>
                                        <span class="btn btn-primary btn-block mb-0" @click="loadEmail('all')">
                                             <span style="color: white"> All Emails</span>
                                        </span>
                                        <label class="sidebar-label">Emails</label>
                                        <div class="list-group list-group-labels" v-for="emailSetting in emailSettings">
                                            <div
                                                class="list-group-item d-flex justify-content-between align-items-center cursor-pointer badge badge-light-primary active"
                                                v-if="emailSetting.id == this.activeEmailId">
                                                <span
                                                    @click="EmailType(emailSetting.username, emailSetting.id, emailSetting.email_account_id)">
                                                    <span style="text-transform: lowercase; font-size: 15px">{{
                                                            emailSetting.username
                                                        }} </span>
                                                </span>
                                                <div
                                                    v-bind:style="{ 'background-color': colors[emailSetting.username] }"
                                                    class="circle"></div>
                                            </div>

                                            <div
                                                class="list-group-item d-flex justify-content-between align-items-center cursor-pointer"
                                                v-else>
                                                <span
                                                    @click="EmailType(emailSetting.username, emailSetting.id, emailSetting.email_account_id)">
                                                    <span style="text-transform: lowercase; font-size: 15px"> {{
                                                            emailSetting.username
                                                        }} </span>
                                                </span>
                                                <div
                                                    v-bind:style="{ 'background-color': colors[emailSetting.username] }"
                                                    class="circle"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- END: sidebar menu -->

                    <!-- BEGIN: Email Compose Modal  -->
                    <EmailComposeForm :emailSettings="emailSettings"></EmailComposeForm>
                    <!-- END: Email Compose Modal -->

                    <!-- BEGIN: Reply All Modal  -->

                    <!--                    <ReplyAllForm @formStatus="emitFormStatus" v-if="Object.keys(replyAllModalEmail).length > 0"-->
                    <!--                                  :email="replyAllModalEmail" :emailSettingsArray="emailSettingsArray"></ReplyAllForm>-->

                    <ReplyAllForm @formStatus="emitFormStatus" v-if="Object.keys(replyAllModalEmail).length > 0"
                                  :email="replyAllModalEmail" :emailSettingsArray="emailSettingsArray"></ReplyAllForm>

                    <!-- END: Reply All Modal -->

                    <!-- BEGIN: Email area  -->
                    <div class="content-right">
                        <div class="content-wrapper main-content1">
                            <div class="content-body">
                                <div class="email-app-area bg-primary">
                                    <!-- Email list Area -->
                                    <div class="email-app-list-wrapper">
                                        <div class="email-app-list">
                                            <div class="email-action card-onepl-1 pr-1">
                                                <div class=" col-12 p-0 m-0 bg-white">
                                                    <div class="card-content">
                                                        <div data-repeater-list="group-a">
                                                            <div>
                                                                <div class="top d-flex flex-wrap">
                                                                    <div class="action-filters flex-grow-1">
                                                                        <div id="DataTables_Table_0_filter"
                                                                             class="dataTables_filter">
                                                                            <div
                                                                                class="input-group form-group d-flex position-relative mt-1 px-2 pr-md-0">
                                                                                <input type="text"
                                                                                       class="form-control border-light-gray btn-height"
                                                                                       placeholder="Search..."
                                                                                       aria-label="Search"
                                                                                       aria-describedby="basic-addon2"
                                                                                       v-model="query.query"
                                                                                       @change="search">
                                                                                <div class="input-group-append">
                                                                                    <button
                                                                                        class="input-group-text search-btn"
                                                                                        @change="search">
                                                                                        <svg
                                                                                            xmlns="http://www.w3.org/2000/svg"
                                                                                            width="23" height="23"
                                                                                            viewBox="0 0 24 24"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-width="2"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            class="feather feather-search feather-16 pb-0 mb-0 mt-0">
                                                                                            <circle cx="11" cy="11"
                                                                                                    r="8"></circle>
                                                                                            <line x1="21" y1="21"
                                                                                                  x2="16.65"
                                                                                                  y2="16.65"></line>
                                                                                        </svg>
                                                                                    </button>

                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div
                                                                        class="actions action-btns d-flex align-items-center flex flex-wrap filter-container pl-1">
                                                                        <div
                                                                            class="dropdown md:w-1/2 sm:w-1 pr-1 filter-dropdown">
                                                                            <button
                                                                                class="btn border dropdown-toggle w-100"
                                                                                type="button"
                                                                                data-toggle="dropdown"
                                                                                aria-haspopup="true"
                                                                                aria-expanded="false">
                                                                                Filter
                                                                            </button>
                                                                            <div
                                                                                class="dropdown-menu dropdown-menu-right py-0 my-0 custom-dropdown"
                                                                                @click="stopPropagation"
                                                                                aria-labelledby="">
                                                                                <div class="col-12 pl-2 pt-1">
                                                                                    <div class="d-inline-flex w-100">
                                                                                        <h6 class="py-0 my-0">
                                                                                            Status</h6>
                                                                                        <span
                                                                                            class="primary pl-20 ml-2 pointer"
                                                                                            @click="resetFilter">Reset</span>
                                                                                    </div>
                                                                                    <div
                                                                                        class="align-items-center text-base pt-1">
                                                                                        <p class="tag">
                                                                                            <input type="checkbox"
                                                                                                   name="read" id="read"
                                                                                                   v-model="query.read">
                                                                                            <label
                                                                                                class="pl-1 py-0 my-0"
                                                                                                for="read">Read</label>
                                                                                        </p>
                                                                                        <p class="tag">
                                                                                            <input type="checkbox"
                                                                                                   name="unread"
                                                                                                   id="unread"
                                                                                                   v-model="query.unread">
                                                                                            <label
                                                                                                class="pl-1 py-0 my-0"
                                                                                                for="unread">Unread</label>
                                                                                        </p>
                                                                                    </div>
                                                                                </div>
                                                                                <div
                                                                                    class="dropdown-divider py-0 my-0"></div>
                                                                                <div class="col-12 pl-2">
                                                                                    <p class="pt-1">
                                                                                        <button type="button" id="asc"
                                                                                                @click="filter"
                                                                                                class=" btn btn-sm btn-primary font-small font-weight-normal stock-order">
                                                                                            Filter
                                                                                        </button>
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div
                                                                            class="dropdown md:w-1/2 sm:w-1 pr-2 sort-dropdown">
                                                                            <button
                                                                                class="btn border dropdown-toggle w-100"
                                                                                type="button"
                                                                                data-toggle="dropdown"
                                                                                aria-haspopup="true"
                                                                                aria-expanded="false">
                                                                                Sort
                                                                            </button>
                                                                            <div
                                                                                class="dropdown-menu dropdown-menu-right py-0 my-0 custom-dropdown"
                                                                                aria-labelledby=""
                                                                                @click="stopPropagation">
                                                                                <div class="col-12 pl-2 pt-2">
                                                                                    <div
                                                                                        class="d-inline-flex w-100">
                                                                                        <h6 class="py-0 my-0">
                                                                                            Sort</h6>
                                                                                        <span
                                                                                            class="primary pl-20 ml-2 pointer"
                                                                                            @click="resetSort">Reset</span>
                                                                                    </div>
                                                                                    <div
                                                                                        class="align-items-center text-base pt-1">
                                                                                        <p class="tag">
                                                                                            <input type="checkbox"
                                                                                                   name="from_name"
                                                                                                   id="from_name"
                                                                                                   v-model="query.from_name"
                                                                                                   v-on:click="check_one()">
                                                                                            <label
                                                                                                class="pl-1 py-0 my-0"
                                                                                                for="from_name">From
                                                                                                Name</label>
                                                                                        </p>
                                                                                    </div>
                                                                                    <div
                                                                                        class="align-items-center text-base">
                                                                                        <p class="tag">
                                                                                            <input type="checkbox"
                                                                                                   name="from_email"
                                                                                                   id="from_email"
                                                                                                   v-model="query.from_email"
                                                                                                   v-on:click="check_one()">
                                                                                            <label
                                                                                                class="pl-1 py-0 my-0"
                                                                                                for="from_email">From
                                                                                                Email</label>
                                                                                        </p>
                                                                                    </div>
                                                                                    <div
                                                                                        class="align-items-center text-base">
                                                                                        <p class="tag">
                                                                                            <input type="checkbox"
                                                                                                   name="subject"
                                                                                                   id="subject"
                                                                                                   v-model="query.subject"
                                                                                                   v-on:click="check_one()">
                                                                                            <label
                                                                                                class="pl-1 py-0 my-0"
                                                                                                for="subject">Subject</label>
                                                                                        </p>
                                                                                    </div>
                                                                                    <div
                                                                                        class="align-items-center text-base">
                                                                                        <p class="tag">
                                                                                            <input type="checkbox"
                                                                                                   name="case_id"
                                                                                                   id="case_id"
                                                                                                   v-model="query.case_id"
                                                                                                   v-on:click="check_one()">
                                                                                            <label
                                                                                                class="pl-1 py-0 my-0"
                                                                                                for="case_id">Case#
                                                                                            </label>
                                                                                        </p>
                                                                                    </div>
                                                                                    <div
                                                                                        class="align-items-center text-base">
                                                                                        <p class="tag">
                                                                                            <input type="checkbox"
                                                                                                   name="date"
                                                                                                   id="date"
                                                                                                   v-model="query.date"
                                                                                                   v-on:click="check_one()">
                                                                                            <label
                                                                                                class="pl-1 py-0 my-0"
                                                                                                for="date">Date
                                                                                            </label>
                                                                                        </p>
                                                                                    </div>
                                                                                </div>
                                                                                <div
                                                                                    class="dropdown-divider py-0 my-0"></div>
                                                                                <div
                                                                                    class="col-12 pl-2 d-inline-flex">
                                                                                    <p class="pt-1">
                                                                                        <button type="button"
                                                                                                id="asce"
                                                                                                @click="sort('asc')"
                                                                                                class=" btn btn-sm btn-primary font-small font-weight-normal stock-order">
                                                                                            Asc
                                                                                        </button>
                                                                                    </p>
                                                                                    <p class="pt-1 pl-3">
                                                                                        <button type="button"
                                                                                                id="desc"
                                                                                                @click="sort('desc')"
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
                                            <!-- email user list start -->
                                            <div class="email-action pl-0 pr-1">
                                                <div class="col-12 px-0">
                                                    <div class="collapsible email-detail-head" id="collapsible">
                                                        <div class="card collapse-header  ml-1"
                                                             @click="changeStatus($event,email.id, email.marked_as_read)"
                                                             role="tablist" :id="'collapseCard'+email.id"
                                                             v-for="(email,index) in emails.data">
                                                            <div id="headingCollapse5" v-if="email.marked_as_read"
                                                                 class="px-1 pt-1 pb-0 card-header d-flex justify-content-between align-items-center"
                                                                 data-toggle="collapse" role="tab"
                                                                 v-bind:data-target='"#collapse6" + email.id'
                                                                 aria-expanded="false" aria-controls="collapse5">
                                                                <div
                                                                    class="collapse-title media custom-class d-flex justify-content-between w-100">
                                                                    <i class="bx bx-mail-send"
                                                                       style="font-size: small; margin-top: 15px"></i>
                                                                    <div class="media-body px-0">
                                                                        <div class="row">
                                                                            <div class="col-sm-4">
                                                                                <span class=""
                                                                                      style="padding-right: 25px">
                                                                                    <div class="collapse-title media">
                                                                                        <div
                                                                                            class="media-body small mt-25">
                                                                                            <span class="">{{
                                                                                                    email.from_name
                                                                                                }}  &lt;
                                                                                                {{
                                                                                                    email.from_email
                                                                                                }}
                                                                                                &gt;</span>
                                                                                               <br>
                                                                                           <div class="d-flex">
                                                                                                <div
                                                                                                    v-bind:style="{ 'background-color': colors[ email.to_email] }"
                                                                                                    class="circle"
                                                                                                    style="margin-top: 3px; margin-right: 5px;">
                                                                                                </div>
                                                                                                <small
                                                                                                    class="d-sm-inline d-none">
                                                                                                        to:{{
                                                                                                        email.to_email
                                                                                                    }}
                                                                                                </small>
                                                                                           </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </span>
                                                                            </div>
                                                                            <div
                                                                                class="text-left  col-sm-2 small"
                                                                                style="margin-top: 10px; position:relative;">
                                                                                <span class="header-subject"
                                                                                      style="padding-right: 25px"> {{
                                                                                        email.subject
                                                                                    }}</span>
                                                                            </div>
                                                                            <div
                                                                                class="text-left col-sm-2 small"
                                                                                style="margin-top: 10px">
                                                                                <span class="" v-if="email.case_id"
                                                                                      style="background-color: #ffcccb;padding: 5px 5px;border-radius: 15px;"> {{
                                                                                        email.case ? email.case.case_number : ''
                                                                                    }}</span>
                                                                            </div>
                                                                            <div id="date-section"
                                                                                 class="col-sm-4 d-flex">
                                                                                <div
                                                                                    class="information d-sm-flex justify-content-end d-none date text-right mt-30">
                                                                                    <p class="header-date">
                                                                                        {{
                                                                                            formatDate(email.date) ? formatDate(email.date) : formatDate(email.created_at)
                                                                                        }}
                                                                                        <span :id="'star'+email.id"
                                                                                              class="favorite warning"
                                                                                              v-if="email.is_stared===1 || email.is_stared===true"
                                                                                              v-on:click="starStatus($event,email.id,email.is_stared)"
                                                                                              style="margin-top: 10px;">
                                                                                           <i :id="'starIcon'+email.id"
                                                                                              class="bx bxs-star"></i>
                                                                                         </span>
                                                                                        <span :id="'star'+email.id"
                                                                                              class="favorite" v-else
                                                                                              v-on:click="starStatus($event,email.id,email.is_stared)"
                                                                                              style="margin-top: 10px;">
                                                                                           <i :id="'starIcon'+email.id"
                                                                                              class="bx bx-star"></i>
                                                                                         </span>
                                                                                    </p>
                                                                                </div>
                                                                                <div class="dropdown"
                                                                                     style="margin-top: 10px;">
                                                                                    <div
                                                                                        class=""
                                                                                        id="third-open-menu"
                                                                                        data-toggle="dropdown"
                                                                                        aria-haspopup="true"
                                                                                        aria-expanded="false">
                                                                                        <i class="bx bx-dots-vertical-rounded mr-0"></i>
                                                                                    </div>
                                                                                    <div
                                                                                        class="dropdown-menu dropdown-menu-right mt-1"
                                                                                        aria-labelledby="second-open-submenu">
                                                                                        <button
                                                                                            class="dropdown-item"
                                                                                            data-target="#replyAllModal"
                                                                                            data-toggle="modal">
                                                                                            <i class="bx bx-reply"></i>
                                                                                            Reply
                                                                                        </button>
                                                                                        <button
                                                                                            @click="replyAllModalEmailSet(index)"
                                                                                            class="dropdown-item"
                                                                                            data-target="#replyAllModal"
                                                                                            data-toggle="modal">
                                                                                            <i class="bx bx-reply-all"></i>
                                                                                            Reply All
                                                                                        </button>
                                                                                        <button
                                                                                            class="dropdown-item"
                                                                                            data-target="#replyAllModal"
                                                                                            data-toggle="modal">
                                                                                            <i class="bx bx-redo"></i>
                                                                                            Forward
                                                                                        </button>
                                                                                        <hr style="margin:0px;">
                                                                                        <button
                                                                                            v-if="email.folder!=='inbox'"
                                                                                            @click="changeFolder(email.id,'inbox')"
                                                                                            class="dropdown-item">
                                                                                            <svg style="margin-right:15px;" viewBox="0 0 24 24" width="15" height="20" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"> <polyline points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline> <path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path> </svg>
                                                                                            Inbox
                                                                                        </button>
                                                                                        <button
                                                                                            v-if="email.folder!=='sent'"
                                                                                            @click="changeFolder(email.id,'sent')"
                                                                                            class="dropdown-item">
                                                                                            <svg style="margin-right:15px;" viewBox="0 0 24 24" width="15" height="20" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"> <line x1="22" y1="2" x2="11" y2="13"></line> <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon> </svg>
                                                                                            Sent
                                                                                        </button>
                                                                                        <button
                                                                                            v-if="email.folder!=='drafts'"
                                                                                            @click="changeFolder(email.id,'drafts')"
                                                                                            class="dropdown-item">
                                                                                            <svg style="margin-right:15px;" viewBox="0 0 24 24" width="15" height="20" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"> <path d="M12 19l7-7 3 3-7 7-3-3z"></path> <path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"></path> <path d="M2 2l7.586 7.586"></path> <circle cx="11" cy="11" r="2"></circle> </svg>
                                                                                            Drafts
                                                                                        </button>
                                                                                        <button
                                                                                            v-if="email.folder!=='junk'"
                                                                                            @click="changeFolder(email.id,'junk')"
                                                                                            class="dropdown-item">
                                                                                            <svg style="margin-right:15px;" viewBox="0 0 24 24" width="15" height="20" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"> <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path> <polyline points="22,6 12,13 2,6"></polyline> </svg>
                                                                                            Junk
                                                                                        </button>
                                                                                        <button
                                                                                            v-if="email.folder!=='trash'"
                                                                                            @click="changeFolder(email.id,'trash')"
                                                                                            class="dropdown-item">
                                                                                            <svg style="margin-right:15px;" viewBox="0 0 24 24" width="15" height="20" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"> <polyline points="3 6 5 6 21 6"></polyline> <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path> <line x1="10" y1="11" x2="10" y2="17"></line> <line x1="14" y1="11" x2="14" y2="17"></line> </svg>
                                                                                            Trash
                                                                                        </button>
                                                                                        <button
                                                                                            v-if="email.folder!=='archive'"
                                                                                            @click="changeFolder(email.id,'archive')"
                                                                                            class="dropdown-item">
                                                                                            <svg style="margin-right:15px;" viewBox="0 0 24 24" width="15" height="20" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"> <polyline points="21 8 21 21 3 21 3 8"></polyline> <rect x="1" y="3" width="22" height="5"></rect> <line x1="10" y1="12" x2="14" y2="12"></line> </svg>
                                                                                            Archive
                                                                                        </button>
                                                                                        <hr style="margin:0px;">
                                                                                        <button
                                                                                            @click="viewCase(email.case.id)"
                                                                                            v-if="email.case_id !== null"
                                                                                            class="dropdown-item">
                                                                                            <i class="bx bx-briefcase"></i>
                                                                                            View Case
                                                                                        </button>
                                                                                        <button
                                                                                            @click="generateCase(email.from_email, email.id)"
                                                                                            v-else
                                                                                            class="dropdown-item">
                                                                                            <i class="bx bx-briefcase"></i>
                                                                                            Generate Case
                                                                                        </button>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div id="headingCollapse5" v-else
                                                                 class="px-1 pt-1 pb-0 card-header d-flex justify-content-between align-items-center"
                                                                 style="background-color: #F2F4F4"
                                                                 data-toggle="collapse" role="tab"
                                                                 v-bind:data-target='"#collapse6" + email.id'
                                                                 aria-expanded="false" aria-controls="collapse5">
                                                                <div
                                                                    class="collapse-title media custom-class d-flex justify-content-between w-100">
                                                                    <i class="bx bx-mail-send"
                                                                       style="font-size: larger; margin-top: 15px"></i>
                                                                    <div class="media-body px-0">
                                                                        <div
                                                                            class="row">
                                                                            <div
                                                                                class="col-sm-4">
                                                                                <span class=""
                                                                                      style="padding-right: 25px">
                                                                                    <div class="collapse-title media">
                                                                                        <div :id='"from" + email.id'
                                                                                             class="media-body mt-25 small"
                                                                                             style="font-weight: bold">
                                                                                            <span class="">{{
                                                                                                    email.from_name
                                                                                                }}  &lt;
                                                                                                {{
                                                                                                    email.fromm
                                                                                                }}

                                                                                                &gt;</span><br>

                                                                                           <div
                                                                                               class="d-flex">
                                                                                                <div
                                                                                                    v-bind:style="{ 'background-color': colors[ email.to_email] }"
                                                                                                    class="circle"
                                                                                                    style="margin-top: 3px; margin-right: 5px;">
                                                                                                </div>
                                                                                                <small
                                                                                                    :id='"to" + email.id'
                                                                                                    class="d-sm-inline d-none"
                                                                                                    style="font-weight: bold">
                                                                                                        to:{{
                                                                                                        email.to_email
                                                                                                    }}
                                                                                                </small>
                                                                                           </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </span>
                                                                            </div>
                                                                            <div
                                                                                class="text-left col-sm-2 small"
                                                                                style="margin-top: 10px; position: relative">
                                                                                <span :id='"subject" + email.id'
                                                                                      class="header-subject"
                                                                                      style="padding-right: 25px; font-weight: bold"> {{
                                                                                        email.subject
                                                                                    }}
                                                                                </span>
                                                                            </div>
                                                                            <div :id='"case-number" + email.id'
                                                                                 class="text-left col-sm-2 small"
                                                                                 style="margin-top: 10px; font-weight: bold;">
                                                                                <span
                                                                                    class="" v-if="email.case_id"
                                                                                    style="background-color: #ffcccb;padding: 5px 5px;border-radius: 15px;"> {{
                                                                                        email.case ? email.case.case_number : ''
                                                                                    }}
                                                                                </span>
                                                                            </div>
                                                                            <div id="date-section"
                                                                                 class="col-sm-4 d-flex">
                                                                                <div
                                                                                    class="information d-sm-flex justify-content-end d-none date text-right mt-30">
                                                                                    <p :id='"date" + email.id'
                                                                                       class="header-date"
                                                                                       style="font-weight: bold;">
                                                                                        {{
                                                                                            formatDate(email.date) ? formatDate(email.date) : formatDate(email.created_at)
                                                                                        }}
                                                                                        <span :id="'star'+email.id"
                                                                                              class="favorite warning"
                                                                                              v-if="email.is_stared===1 || email.is_stared===true"
                                                                                              v-on:click="starStatus($event,email.id,email.is_stared)"
                                                                                              style="margin-top: 10px;">
                                                                                           <i :id="'starIcon'+email.id"
                                                                                              class="bx bxs-star"></i>
                                                                                         </span>
                                                                                        <span :id="'star'+email.id"
                                                                                              class="favorite" v-else
                                                                                              v-on:click="starStatus($event,email.id,email.is_stared)"
                                                                                              style="margin-top: 10px;">
                                                                                           <i :id="'starIcon'+email.id"
                                                                                              class="bx bx-star"></i>
                                                                                         </span>
                                                                                    </p>
                                                                                </div>
                                                                                <div class="dropdown"
                                                                                     style="margin-top: 10px;">
                                                                                    <div
                                                                                        class=""
                                                                                        id="third-open-menu"
                                                                                        data-toggle="dropdown"
                                                                                        aria-haspopup="true"
                                                                                        aria-expanded="false">
                                                                                        <i class="bx bx-dots-vertical-rounded mr-0"></i>
                                                                                    </div>
                                                                                    <div
                                                                                        class="dropdown-menu dropdown-menu-right mt-1"
                                                                                        aria-labelledby="second-open-submenu">
                                                                                        <button
                                                                                            class="dropdown-item"
                                                                                            data-target="#replyAllModal"
                                                                                            data-toggle="modal">
                                                                                            <i class="bx bx-reply"></i>
                                                                                            Reply
                                                                                        </button>
                                                                                        <button
                                                                                            @click="replyAllModalEmailSet(index)"
                                                                                            class="dropdown-item"
                                                                                            data-target="#replyAllModal"
                                                                                            data-toggle="modal">
                                                                                            <i class="bx bx-reply-all"></i>
                                                                                            Reply All
                                                                                        </button>
                                                                                        <button
                                                                                            class="dropdown-item"
                                                                                            data-target="#replyAllModal"
                                                                                            data-toggle="modal">
                                                                                            <i class="bx bx-redo"></i>
                                                                                            Forward
                                                                                        </button>
                                                                                        <hr style="margin:0px;">
                                                                                        <button
                                                                                            v-if="email.folder!=='inbox'"
                                                                                            @click="changeFolder(email.id,'inbox')"
                                                                                            class="dropdown-item">
                                                                                            <svg style="margin-right:15px;" viewBox="0 0 24 24" width="15" height="20" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"> <polyline points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline> <path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path> </svg>
                                                                                            Inbox
                                                                                        </button>
                                                                                        <button
                                                                                            v-if="email.folder!=='sent'"
                                                                                            @click="changeFolder(email.id,'sent')"
                                                                                            class="dropdown-item">
                                                                                            <svg style="margin-right:15px;" viewBox="0 0 24 24" width="15" height="20" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"> <line x1="22" y1="2" x2="11" y2="13"></line> <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon> </svg>
                                                                                            Sent
                                                                                        </button>
                                                                                        <button
                                                                                            v-if="email.folder!=='drafts'"
                                                                                            @click="changeFolder(email.id,'drafts')"
                                                                                            class="dropdown-item">
                                                                                            <svg style="margin-right:15px;" viewBox="0 0 24 24" width="15" height="20" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"> <path d="M12 19l7-7 3 3-7 7-3-3z"></path> <path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"></path> <path d="M2 2l7.586 7.586"></path> <circle cx="11" cy="11" r="2"></circle> </svg>
                                                                                            Drafts
                                                                                        </button>
                                                                                        <button
                                                                                            v-if="email.folder!=='junk'"
                                                                                            @click="changeFolder(email.id,'junk')"
                                                                                            class="dropdown-item">
                                                                                            <svg style="margin-right:15px;" viewBox="0 0 24 24" width="15" height="20" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"> <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path> <polyline points="22,6 12,13 2,6"></polyline> </svg>
                                                                                            Junk
                                                                                        </button>
                                                                                        <button
                                                                                            v-if="email.folder!=='trash'"
                                                                                            @click="changeFolder(email.id,'trash')"
                                                                                            class="dropdown-item">
                                                                                            <svg style="margin-right:15px;" viewBox="0 0 24 24" width="15" height="20" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"> <polyline points="3 6 5 6 21 6"></polyline> <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path> <line x1="10" y1="11" x2="10" y2="17"></line> <line x1="14" y1="11" x2="14" y2="17"></line> </svg>
                                                                                            Trash
                                                                                        </button>
                                                                                        <button
                                                                                            v-if="email.folder!=='archive'"
                                                                                            @click="changeFolder(email.id,'archive')"
                                                                                            class="dropdown-item">
                                                                                            <svg style="margin-right:15px;" viewBox="0 0 24 24" width="15" height="20" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"> <polyline points="21 8 21 21 3 21 3 8"></polyline> <rect x="1" y="3" width="22" height="5"></rect> <line x1="10" y1="12" x2="14" y2="12"></line> </svg>
                                                                                            Archive
                                                                                        </button>
                                                                                        <hr style="margin:0px;">
                                                                                        <button
                                                                                            @click="viewCase(email.case.id)"
                                                                                            v-if="email.case_id !== null"
                                                                                            class="dropdown-item">
                                                                                            <i class="bx bx-briefcase"></i>
                                                                                            View Case
                                                                                        </button>
                                                                                        <button
                                                                                            @click="generateCase(email.fromm, email.id)"
                                                                                            v-else
                                                                                            class="dropdown-item">
                                                                                            <i class="bx bx-briefcase"></i>
                                                                                            Generate Case
                                                                                        </button>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div v-bind:id='"collapse6" +email.id' role="tabpanel"
                                                                 aria-labelledby="headingCollapse5"
                                                                 class="collapse">
                                                                <div>
                                                                    <div class="card-content custom-class">
                                                                        <div class="card-body py-0">
                                                                            <div
                                                                                class="media-body email-space d-flex justify-content-between py-0">
                                                                                <div>
                                                                                    <span class="d-sm-inline">
                                                                                        From:  {{ email.from_name }}
                                                                                    </span>
                                                                                    <span class="d-sm-inline">
                                                                                        &lt;{{
                                                                                            email.fromm
                                                                                        }}&gt;
                                                                                    </span>
                                                                                </div>
                                                                                <div>
                                                                                    <button type="button"
                                                                                            title="Mark As Unread"
                                                                                            class="mark-as-unread"
                                                                                            @click="emailMark($event, email.id)">
                                                                                        <svg class="d-inline-block mr-1"
                                                                                             xmlns="http://www.w3.org/2000/svg"
                                                                                             width="24" height="24"
                                                                                             style="fill: #CACACA;transform: ;msFilter:;">
                                                                                            <path
                                                                                                d="M18 2H6c-1.103 0-2 .897-2 2v18l8-4.572L20 22V4c0-1.103-.897-2-2-2zm0 16.553-6-3.428-6 3.428V4h12v14.553z"></path>
                                                                                        </svg>
                                                                                    </button>
                                                                                    <a :href="'#' + email.id ">
                                                                                        <button type="button"
                                                                                                title="Reply"
                                                                                                @click="goto">
                                                                                            <svg
                                                                                                class="d-inline-block mr-1"
                                                                                                xmlns="http://www.w3.org/2000/svg"
                                                                                                width="20" height="20"
                                                                                                viewBox="0 0 24 24"
                                                                                                style="fill: #CACACA;transform: ;msFilter:;">
                                                                                                <path
                                                                                                    d="M10 11h6v7h2v-8a1 1 0 0 0-1-1h-7V6l-5 4 5 4v-3z"></path>
                                                                                            </svg>
                                                                                        </button>
                                                                                    </a>
                                                                                </div>
                                                                            </div>
                                                                            <div class="media-body email-space">
                                                                                <span class="d-sm-inline">
                                                                                    To: {{
                                                                                        email.to_name == 0 ? '' : email.to_name
                                                                                    }}
                                                                                </span>
                                                                                <span class="d-sm-inline">
                                                                                     &lt;{{
                                                                                        email.to_email ? email.to_email : ''
                                                                                    }}&gt;
                                                                                </span>
                                                                            </div>
                                                                            <div class="media-body email-space"
                                                                                 v-if="email.email_ccs.length>0">
                                                                                <span class="d-sm-inline">
                                                                                    Cc:
                                                                                </span>
                                                                                <span class="d-sm-inline">
                                                                                     &lt;{{
                                                                                        ccString(email.email_ccs)
                                                                                    }}&gt;
                                                                                </span>
                                                                            </div>
                                                                            <div class="media-body email-space">
                                                                                <span
                                                                                    class="d-sm-inline">
                                                                                     <span
                                                                                         class=""> Subject:</span>
                                                                                    {{ email.subject }}
                                                                                </span>
                                                                            </div>
                                                                            <p class="text-bold-500"></p>
                                                                            <div class="image ">
                                                                                <p>
                                                                                    <span v-html="email.body"></span>
                                                                                </p>
                                                                            </div>
                                                                            <!--                                                                            <p class="mb-0">Sincerely yours,</p>-->
                                                                            <!--                                                                            <p class="text-bold-500">Careox Dev-->
                                                                            <!--                                                                                Teams</p>-->
                                                                            <div v-if="email.attachments.length>0">
                                                                                <p class="text-bold-500">Attached File
                                                                                </p>
                                                                                <span
                                                                                    v-for="attachment in email.attachments"
                                                                                    class=" py-0">

                                                                                     <span
                                                                                         v-if="(attachment.content_id) && (attachment.content_type == 'png' || attachment.content_type == 'jpg' || attachment.content_type == 'jpeg' || attachment.content_type == 'jfif' || attachment.content_type =='pjpeg' || attachment.content_type =='pjp' || attachment.content_type =='png' || attachment.content_type == 'svg')">

                                                                                        <span class="mr-1">
                                                                                            <img
                                                                                                :src="'/storage/images/'+attachment.content_id">
                                                                                        </span>
                                                                                    </span>

                                                                                <span class="mr-1" v-else>
                                                                                    <a :href="attachment.url"
                                                                                       target="_blank"
                                                                                       style="color: #727E8C">
                                                                                        {{
                                                                                            attachment.content_id ? attachment.content_id : attachment.name + '(' + attachmentFileSize(attachment.size) + ')'
                                                                                        }}
                                                                                    </a>
                                                                                    <td class="text-small py-0 my-0 action pr-1">
                                                                                        <span
                                                                                            class="d-inline-flex align-items-center action">
                                                                                            <a :href="route('export.attachment',attachment.id)">
                                                                                                <span class=""
                                                                                                      style="color: #727E8C">
                                                                                                    <i class="bx bx-download font-medium-1 align-items-center text-center show1 ml-2"></i>
                                                                                                </span>
                                                                                            </a>
                                                                                        </span>
                                                                                    </td>
                                                                                </span>
                                                                                </span>
                                                                            </div>
                                                                            <div
                                                                                v-if="email.inline_attachments.length>0">
                                                                                <p class="text-bold-500">Attached File
                                                                                </p>
                                                                                <span
                                                                                    v-for="attachment in email.inline_attachments"
                                                                                    class=" py-0">
<!--                                                                                    <span-->
                                                                                    <!--                                                                                        v-if="!email.body.includes(attachment.content_id)">-->
                                                                                    <span class="mr-1"
                                                                                          v-if="attachment.content_id && (attachment.content_type == 'jpg' || attachment.content_type == 'jpeg' || attachment.content_type == 'jfif' || attachment.content_type =='pjpeg' || attachment.content_type =='pjp' || attachment.content_type =='png' || attachment.content_type == 'svg')">
                                                                                           <span
                                                                                               v-if="attachment.content_id">
                                                                                                <img
                                                                                                    :src="'/storage/images/'+attachment.content_id">
                                                                                           </span>


                                                                                        <!--                                                                                     </span>-->
                                                                                    <span class="mr-1" v-else>
                                                                                    <a :href="attachment.url"
                                                                                       target="_blank"
                                                                                       style="color: #727E8C">
                                                                                        {{
                                                                                            attachment.content_id ? attachment.content_id : attachment.name + '(' + attachmentFileSize(attachment.size) + ')'
                                                                                        }}
                                                                                    </a>
                                                                                <td class="text-small py-0 my-0 action pr-1">
                                                                                    <span
                                                                                        class="d-inline-flex align-items-center action">
                                                                                        <a :href="route('export.attachment',attachment.id)">
                                                                                            <span class=""
                                                                                                  style="color: #727E8C">
                                                                                                <i class="bx bx-download font-medium-1 align-items-center text-center show1 ml-2"></i>
                                                                                            </span>
                                                                                        </a>
                                                                                    </span>
                                                                                </td>
                                                                                    </span>
                                                                                    </span>
                                                                                    <!--                                                                                </span>-->
                                                                                </span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="card-footer pt-0">
                                                                        </div>
                                                                        <div v-if="email.child_emails.length>0">
                                                                            <div class="border-top"
                                                                                 v-for="childEmail in email.child_emails">
                                                                                <div class="card-body py-1">
                                                                                    <div
                                                                                        class="media-body  email-space">
                                                                                    <span class="d-sm-inline">
                                                                                      From:  {{ childEmail.from_name }}
                                                                                    </span>
                                                                                        <span class="d-sm-inline">
                                                                                        &lt;{{ childEmail.from_email }}&gt;
                                                                                    </span>
                                                                                    </div>
                                                                                    <div
                                                                                        class="media-body email-space">
                                                                                    <span class="d-sm-inline">
                                                                                      To:  {{ childEmail.to_name }}
                                                                                    </span>
                                                                                        <span class="d-sm-inline">
                                                                                        &lt;{{ childEmail.to_email }}&gt;
                                                                                    </span>
                                                                                    </div>
                                                                                    <div
                                                                                        class="media-body email-space"
                                                                                        v-if="childEmail.email_ccs.length>0">
                                                                                    <span class="d-sm-inline">
                                                                                      Cc:
                                                                                    </span>
                                                                                        <span class="d-sm-inline">
                                                                                        &lt;{{
                                                                                                ccString(childEmail.email_ccs)
                                                                                            }}&gt;
                                                                                    </span>
                                                                                    </div>
                                                                                    <div
                                                                                        class="media-body email-space">
                                                                                    <span
                                                                                        class="d-sm-inline">
                                                                                         <span
                                                                                             class=""> Subject RE:</span>
                                                                                        {{ childEmail.subject }}
                                                                                    </span>
                                                                                    </div>

                                                                                    <div class="image">
                                                                                        <p>
                                                                                            <span
                                                                                                v-html="childEmail.body">
                                                                                        </span>
                                                                                        </p>
                                                                                    </div>
                                                                                    <!--                                                                                    <p class="mb-0">Sincerely yours,</p>-->
                                                                                    <!--                                                                                    <p class="text-bold-500">Careox Dev-->
                                                                                    <!--                                                                                        Teams-->
                                                                                    <!--                                                                                    </p>-->
                                                                                    <span
                                                                                        v-for="attachment in childEmail.attachments"
                                                                                        class="d-flex">
                                                                                <div class="file d-inline mr-1">

                                                                                </div>


                                                                                          <span class="mr-1"
                                                                                                v-if="attachment.content_id && (attachment.content_type == 'jpg' || attachment.content_type == 'jpeg' || attachment.content_type == 'jfif' || attachment.content_type =='pjpeg' || attachment.content_type =='pjp' || attachment.content_type =='png' || attachment.content_type == 'svg')">
                                                                                           <span
                                                                                               v-if="attachment.content_id">
                                                                                                <img
                                                                                                    :src="'/storage/images/'+attachment.content_id">
                                                                                           </span>
                                                                                          </span>

                                                                                        <!--                                                                                     </span>-->
                                                                                    <span class="mr-1" v-else>
                                                                                    <a :href="attachment.url"
                                                                                       target="_blank"
                                                                                       style="color: #727E8C">
                                                                                        {{
                                                                                            attachment.content_id ? attachment.content_id : attachment.name + '(' + attachmentFileSize(attachment.size) + ')'
                                                                                        }}
                                                                                    </a>
                                                                                           <td class="text-small py-0 my-0 action pr-1">
                                                                                    <span
                                                                                        class="d-inline-flex align-items-center action">
                                                                                            <a :href="route('export.attachment',attachment.id)">
                                                                                                <span
                                                                                                    class=""
                                                                                                    style="color: #727E8C">
                                                                                                    <i class="bx bx-download font-medium-1 align-items-center text-center show1"></i>
                                                                                                </span>
                                                                                            </a>
                                                                                    </span>
                                                                                </td>
                                                                                        </span>





                                                                            </span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row px-2 mb-4"
                                                                             v-show="isShow"
                                                                             :id="email.id">
                                                                            <!-- quill editor for reply message -->
                                                                            <div class="col-12 px-0">
                                                                                <EmailForm :email="email"
                                                                                           :emailSettingsArray="emailSettingsArray"
                                                                                           :ref="'markdowndetails'+email.id"></EmailForm>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ps__rail-x"
                                                                         style="left: 0px; bottom: -254px;">
                                                                        <div class="ps__thumb-x" tabindex="0"
                                                                             style="left: 0px; width: 0px;">
                                                                        </div>
                                                                    </div>
                                                                    <div class="ps__rail-y"
                                                                         style="top: 254px; height: 767px; right: 0px;">
                                                                        <div class="ps__thumb-y" tabindex="0"
                                                                             style="top: 191px; height: 576px;">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 ">
                                                            <pagination :links="emails.links"
                                                                        class="float-right">
                                                            </pagination>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--/ Email list Area -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </admin-layout>
</template>

<script>

import moment from 'moment';
import Label from "@/Jetstream/Label";
import Button from "../../Jetstream/Button";
import EmailForm from "@/components/EmailForm";
import EmailComposeForm from "@/components/EmailComposeForm";
import ReplyAllForm from "@/components/ReplyAllForm";
import Pagination from "../../admin/Pagination";
import AdminLayout from "../../Layouts/AdminLayout";
import JetInputError from './../../Jetstream/InputError'
import ConfirmatiomModal from "../SweetAlert/ConfirmatiomModal";

export default {
    name: "Index",
    props: [
        'type',
        'count',
        'errors',
        'emails',
        'colors',
        'params',
        'junkCount',
        'sentCount',
        'inboxCount',
        'trashCount',
        'draftCount',
        'activeEmail',
        'archiveCount',
        'current_page',
        'emailSettings',
        'activeEmailId',
        'emailAccountId',
    ],
    components: {
        Label,
        Button,
        EmailForm,
        EmailComposeForm,
        ReplyAllForm,
        Pagination,
        AdminLayout,
        JetInputError,
        ConfirmatiomModal
    },
    data() {
        return {
            form: this.$inertia.form({
                searchWord: '',
                id: ''
            }),
            query: {
                query: '',
                id: false,
                from_name: false,
                from_email: false,
                subject: false,
                case_id: false,
                date: false,
                email_account_id: '',
                read: false,
                unread: false,
                direction: null,
                type: null,
                email: null
            },
            itemId: '',
            isShow: false,
            sweetAlert: false,
            searchItem: false,
            searchCases: [],
            orderId: [],
            productId: [],
            product_id: [],
            validated: true,
            successAlert: 0,
            activeChannelEmail: '',
            baseUrl: '',
            fetchActive: false,
            lastOpenCollapseId: '',
            emailSettingsArray: [],
            replyAllModalEmail: {},
        }
    },
    beforeMount() {
        this.baseUrl = window.location.origin
        document.title = process.env.MIX_APP_NAME + " - Ejogga-Email"; 
        let arr = [];
        this.emailSettings.forEach(function (emailSettings) {
            arr.push(emailSettings.username.toLowerCase());
        });
        this.emailSettingsArray = arr;
        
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
        emitFormStatus(value) {
            this.replyAllModalEmail = {};
        },
        replyAllModalEmailSet(index) {
            this.replyAllModalEmail = this.emails.data[index];
        },
        ccString(ccAddresses) {
            let address = '';
            ccAddresses.forEach(function (ccAddresse, key) {
                if (key === 0) {
                    address = ccAddresse.address;
                } else {
                    address = address.concat(", ", ccAddresse.address);
                }
            })
            return address;
        },

        attachmentFileSize(size) {
            if (size > 1023 && size <= 1048575) {
                return (size / 1024).toFixed(1) + ' KB';
            }
            if (size > 1048575) {
                return (size / 1048576).toFixed(1) + ' MB';
            }
            return size + ' B';
        },

        EmailType(email, id, email_account_id) {
            this.activeChannelEmail = email;
            this.$inertia.visit(route('fetch.specific.email'), {
                method: 'get',
                data: {
                    email: email,
                    id: id,
                    email_account_id: email_account_id
                }
            })
        },

        chennalEmail() {
            this.fetchActive = true;
            this.$inertia.visit(route('fetch-email.create'), {
                method: 'get',
                data: {
                    email: this.activeEmail
                }
            })
        },
        showSuccessAlert() {
            this.successAlert = 1;
        },
        loadEmail(type) {
            console.log(this.activeEmail, 'active');
            this.$inertia.visit(route('fetch-email.index'), {
                method: 'get',
                data: {
                    type: type,
                    email: this.activeEmail,
                    id: this.activeEmailId,
                }
            })
        },

        changeStatus(e, id, markAsRead) {
            let target = e.target;
            let self = this;
            $('.collapse-header').on('shown.bs.collapse', function () {
                e.stopImmediatePropagation();
                $('.collapse').removeClass('show')
                $('.card-header').removeClass('back').addClass('collapsed');
                if (!$(target).hasClass('.card-header')) {
                    $(target).closest('.card-header').siblings().addClass('show')
                    $(target).closest('.card-header').addClass('back').removeClass('collapsed').removeClass('addColor');
                } else {
                    $(target).addClass('back').removeClass('collapsed');
                    $(target).siblings().addClass('show')
                }
                target = null;
            });
            $('.collapse-header').on('hidden.bs.collapse', function () {
                self.isShow = false;
                if (!$(target).hasClass('.card-header')) {
                    $(target).closest('.card-header').removeClass('back').addClass('addColor');
                } else {
                    $('.card-header').removeClass('back');
                }
                target = null;
            });

            if (this.lastOpenCollapseId !== '' && this.lastOpenCollapseId !== id) {
                if (this.$refs["markdowndetails" + this.lastOpenCollapseId][0].form.body !== '') {
                    let collapseId = this.lastOpenCollapseId;
                    let previousReplyFormData = new FormData();
                    previousReplyFormData.append('form[id]', this.$refs["markdowndetails" + this.lastOpenCollapseId][0].form.id);
                    previousReplyFormData.append('form[from_name]', this.$refs["markdowndetails" + this.lastOpenCollapseId][0].form.from_email);
                    previousReplyFormData.append('form[to_name]', this.$refs["markdowndetails" + this.lastOpenCollapseId][0].form.to_email);
                    previousReplyFormData.append('form[cc]', this.$refs["markdowndetails" + this.lastOpenCollapseId][0].form.cc);
                    previousReplyFormData.append('form[subject]', this.$refs["markdowndetails" + this.lastOpenCollapseId][0].form.subject);
                    previousReplyFormData.append('form[body]', this.$refs["markdowndetails" + this.lastOpenCollapseId][0].form.body);
                    previousReplyFormData.append('form[case_id]', this.$refs["markdowndetails" + this.lastOpenCollapseId][0].form.case_id ? this.$refs["markdowndetails" + this.lastOpenCollapseId][0].form.case_id : '');
                    if (Object.keys(this.$refs["markdowndetails" + this.lastOpenCollapseId][0].form.attachments).length > 0) {
                        for (let i = 0; i < this.$refs["markdowndetails" + this.lastOpenCollapseId][0].form.attachments.length; i++) {
                            previousReplyFormData.append('files[]', this.$refs["markdowndetails" + this.lastOpenCollapseId][0].form.attachments[i]);
                        }
                    }
                    axios.post('drafts-email', previousReplyFormData)
                        .then(response => {

                            console.log(response);

                            if (response.data.message === 'Mail not move to drafts folder live successfully.') {
                                alert("Mail not saved to drafts folder.");
                            }
                            if (response.data.message === 'Mail move to drafts folder live successfully.') {
                                this.$refs["markdowndetails" + collapseId][0].form.body = '';
                                this.count['drafts'] = this.count['drafts'] + 1;
                                document.getElementById("draftsFolderCount").innerHTML = this.count['drafts'];
                                alert("Mail saved to drafts folder.");
                            }
                        });
                }
            }
            this.lastOpenCollapseId = id;

            if (markAsRead === 0 || markAsRead == false) {
                document.getElementById("from" + id).style.fontWeight = "400";
                document.getElementById("to" + id).style.fontWeight = "400";
                document.getElementById("subject" + id).style.fontWeight = "400";
                document.getElementById("case-number" + id).style.fontWeight = "400";
                document.getElementById("date" + id).style.fontWeight = "400";
                axios.post('email-status', {
                    "email_id": id,
                    "markAsRead": markAsRead
                })
                    .then(responseData => {
                        this.emails = responseData.data
                    });
            }

            var obj = this.emails.data.find(function (element) {
                return element.id === id;
            }``);


            var objFound_bool = false;
            for (var i = 0; i < this.emails.data.length; i++) {
                if (obj.id === this.emails.data[i].id) {
                    objFound_bool = true;
                }
            }
            if (!objFound_bool) {
                this.emails.data.push(obj)
            }
        },
        emailBodyFirstChar(text) {
            text.charAt(0);
        },

        emailMark(e, id) {
            $('#headingCollapse5').click()
            axios.post('email-mark', {
                "email_id": id,
            })
                .then(responseData => {
                    this.emails = responseData.data
                });
        },

        check_single: function (orderIDD) {
            this.orderId = [];
            this.validated = false;
            this.orderId.push(orderIDD);
            this.productId = [];
        },
        check_prod: function (id, item) {
            if (this.orderId[0] != id) {
                this.orderId = [];
                this.productId = [];
            }
            this.productId.push(item);
        },
        saveCase() {
            this.$inertia.visit(route('cases.store'), {
                method: 'post',
                data: {
                    order_id: this.orderId,
                    product_id: this.productId,
                    query: this.form.searchWord,
                    email_id: this.form.id
                }
            })
            $('#addItem').modal('hide')
        },
        saveCaseWithOutOrder() {
            this.$inertia.visit(route('cases.store'), {
                method: 'post',
                data: {
                    email_id: this.form.id,
                    from_email: this.form.searchWord
                }
            })
            $('#addItem').modal('hide')
        },

        viewCase(case_id) {
            this.$inertia.visit(route('cases.show', case_id), {
                method: 'get',
                data: {}
            })
            alert(id);
        },

        generateCase(from_email, id) {
            this.form.searchWord = from_email;
            this.orderId = [];
            this.productId = [];
            this.form.id = id
            axios.get("search-email-case", {
                params: {
                    word: this.form.searchWord,
                },
            })
                .then((response) => {
                    if (response.data.orders) {
                        $('#addItem').modal('show');
                        this.searchCases = response.data.orders
                        console.log(this.searchCases, '354670978654356789099');
                    } else {
                    }
                });
        },

        changeFolder(id, moveToFolder) {
            this.$inertia.visit(route('change.folder', [id, moveToFolder]), {
                method: 'get'
            })
        },

        starStatus(e, id, status) {
            e.stopPropagation();
            axios.get("email-star-status", {
                params: {
                    emailId: id,
                    starStatus: status
                },
            })
                .then((response) => {
                    if (response.data.email.is_stared === 1 || response.data.email.is_stared === true) {
                        $('#star' + id).addClass('warning');
                        $('#starIcon' + id).removeClass('bx-star');
                        $('#starIcon' + id).addClass('bxs-star');
                    } else {
                        $('#star' + id).removeClass('warning');
                        $('#starIcon' + id).removeClass('bxs-star');
                        $('#starIcon' + id).addClass('bx-star');
                    }
                });
        },

        modalToggle() {
            this.$emit("input", !this.value);
        },

        showFilter() {
            eventHub.$emit('show-guest-advanced-filter');
            this.filter = false;
        },

        hideFilter() {
            eventHub.$emit('hide-guest-advanced-filter');
            this.filter = true;
        },

        filtersMethod() {
            return this.filter ? this.showFilter() : this.hideFilter();
        },

        formatDate(date) {
            return moment(date).format('h:mm a DD MMM YY')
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
            this.$inertia.delete(`/stock-items/${this.itemId}`)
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
            this.query.from_name = '';
            this.query.from_email = '';
            this.query.case_id = '';
            this.query.subject = '';
            this.query.date = '';
            this.query.type = this.type;
            this.query.id = this.params['id'];
            this.query.email = this.params['email'];
            this.loadData();
        },
        resetFilter() {
            this.query = {};
            this.query.from_name = '';
            this.query.from_email = '';
            this.query.subject = '';
            this.query.read = '';
            this.query.unread = '';
            this.query.type = this.type;
            this.query.id = this.params['id'];
            this.query.email = this.params['email'];
            this.loadData();
        },
        search() {
            this.searchItem = true;
            this.query.type = this.type;
            this.loadData()
        },
        filter() {
            this.query.type = this.type;
            this.loadData();
        },
        sort(direction) {
            this.query.direction = direction;
            this.query.type = this.type;
            this.loadData();
        },
        check_one() {
            if (this.query.from_name = false) {
                this.query.from_name = true;
                this.query.from_email = [];
                this.query.subject = [];
                this.query.case_id = [];
                this.query.date = [];
            }
            if (this.query.from_email = false) {
                this.query.from_email = true;
                this.query.from_name = [];
                this.query.subject = [];
                this.query.case_id = [];
                this.query.date = [];
            }
            if (this.query.case_id = false) {
                this.query.case_id = true;
                this.query.from_email = [];
                this.query.from_name = [];
                this.query.subject = [];
                this.query.date = [];
            }
            if (this.query.subject = false) {
                this.query.subject = true;
                this.query.from_name = [];
                this.query.from_email = [];
                this.query.case_id = [];
                this.query.date = [];
            }
            if (this.query.date = false) {
                this.query.date = true;
                this.query.from_name = [];
                this.query.from_email = [];
                this.query.subject = [];
                this.query.case_id = [];
            }
        },
        goto() {
            this.isShow = !this.isShow;
        },
        loadData() {
            let query = {};
            for (let item in this.query) {
                if (this.query[item]) {
                    Object.assign(query, {[item]: this.query[item]})
                }
            }
            this.$inertia.visit(route('fetch-email.index'), {
                method: 'get',
                data: {
                    ...query
                }
            })
        },
    }
}
</script>

<style scoped>

/*@import '../../../../public/frest/css/st';*/
@import '../../../../public/frest/css/pages/app-email.css';
@import '../../../../public/frest/css/core/menu/menu-types/horizontal-menu.css';
@import '../../../../public/frest/vendors/css/editors/quill/quill.snow.css';

.email-space {
    padding-bottom: 6px;
}

/*#AppleMailSignature{*/
/*   */
/*}*/
.appMail {
    display: none !important;
}

/*.custom-class {*/
/*    */
/*    font-family: "IBM Plex Sans", Helvetica, Arial, serif;*/

/*    font-size: 13px;*/
/*}*/

.show {
    margin-top: 29px;
}

.show1 {
    margin-top: 9px;
}

.file {
    margin-top: 29px;
}

.tag {
    line-height: 1rem;
    margin-bottom: 0px !important;
    margin-top: 0px !important;
    padding-bottom: 11px !important;
    padding-top: 0px !important;
}

.date {
    font-size: 13px;

}

.action {
    margin-right: 4px !important;
    margin-top: 10px !important;
    margin-bottom: 10px !important;
}

.circle {
    height: 10px;
    width: 10px;
    border-radius: 25px;
}

.back {
    background-color: red !important;
    color: #FFFFFF !important;
}

.email-action {
    background-color: #F2F4F4;
}

table thead th {
    vertical-align: bottom;
    border-bottom: 1px solid #d2d6dc;
}

.custom-dropdown {
    margin-top: 0.5rem !important;
}

.addColor {
    background-color: #FFFFFF !important;
}

table {
    display: block;
    overflow-x: auto;
    white-space: nowrap;
}

.card {
    border: none !important;
}

.modal1 {
    width: 1000px;
}

.categories-list {
    margin: 20px 0px;
}

.categories-list .category {
    font-size: 14px;
    display: flex;
    flex-direction: column;
    position: relative;
    padding: 3px 0px 3px 22px;
    font-weight: 300;
    display: flex;
}

.categories-list .category label {
    width: 100%;
}

.categories-list .category a {
    color: #95939a;
    position: absolute;
    right: 0px;
    z-index: 1000;
}

html {
    scroll-behavior: smooth;
}

.categories-list .category input[type=checkbox] {
    margin: 0px 10px 0px 0px;
    position: absolute;
    left: 0px;
    top: 7px;
}

.categories-list .category .subcategories {
    margin-left: 0px;
    display: none;
    padding: 5px;
    flex-direction: column;
}

.categories-list .category .subcategories .category {
    padding-left: 22px;
    flex-direction: column;
}

.categories-list .category .subcategories .category:last-child {
    border-bottom: none;
}

table thead th {
    vertical-align: bottom;
    border-bottom: 1px solid #d2d6dc;
}

.form-check-label {
    margin-top: 4px;
}

span[disabled="disabled"] {
    pointer-events: none;
    opacity: 1;
    color: white !important;
    display: none;
}

.excel {
    color: forestgreen !important;
}

.main-content1 {
    background-color: #F2F4F4;
}

.header-subject {
    white-space: nowrap;
    width: 220px;
    overflow: hidden;
    text-overflow: ellipsis;
    position: absolute;
}


#date-section {
    justify-content: end;
}

.header-date {
    margin-top: 8px;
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

    @media (max-width: 1243px) {
        .header-date {
            margin-right: -2px !important;
            font-size: 13px;
            margin-top: 10px;
            font-weight: bold;
        }
    }
    @media (max-width: 1440px) {
        .header-date {
            font-size: 3px;
        }
    }
}
</style>
