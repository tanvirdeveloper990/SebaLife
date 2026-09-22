<script setup>
import axios from 'axios';
import CustomersManager from '../components/CustomersManager.vue';
import { can } from '../store';

const allow = { create: can('customers.create'), edit: can('customers.edit'), delete: can('customers.delete'), purchase: can('purchases.create') };
</script>

<template>
    <CustomersManager :http="axios" admin :allow="allow" title="Customers" />
</template>
