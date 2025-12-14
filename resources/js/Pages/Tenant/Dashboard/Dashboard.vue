<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { Chart } from 'highcharts-vue';
import Highcharts from 'highcharts';
import { computed } from 'vue';

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({
            total_services: 0,
            total_counters: 0,
            total_queue_today: 0,
            active_counters: 0,
        }),
    },
    charts: {
        type: Object,
        default: () => ({
            trendLast7Days: [],
            queueByService: [],
            queueStatus: [],
        }),
    },
    recentActivities: {
        type: Array,
        default: () => [],
    },
});

// Chart 1: Line Chart - Tren 7 Hari Terakhir
const trendChartOptions = computed(() => ({
    chart: {
        type: 'line',
        backgroundColor: 'transparent',
        height: 300,
    },
    title: {
        text: 'Tren Antrian 7 Hari Terakhir',
        style: { color: '#fff', fontSize: '16px', fontWeight: 'bold' },
    },
    xAxis: {
        categories: props.charts?.trendLast7Days?.map(d => d.day) || [],
        labels: { style: { color: '#bfdbfe' } },
        lineColor: '#60a5fa',
    },
    yAxis: {
        title: { text: 'Jumlah Antrian', style: { color: '#bfdbfe' } },
        labels: { style: { color: '#bfdbfe' } },
        gridLineColor: '#60a5fa',
        gridLineWidth: 0.5,
    },
    series: [{
        name: 'Antrian',
        data: props.charts?.trendLast7Days?.map(d => d.count) || [],
        color: '#60a5fa',
        lineWidth: 3,
        marker: {
            fillColor: '#3b82f6',
            lineWidth: 2,
            lineColor: '#fff',
        },
    }],
    legend: { itemStyle: { color: '#bfdbfe' } },
    credits: { enabled: false },
}));

// Chart 2: Column Chart - Antrian per Layanan
const serviceChartOptions = computed(() => ({
    chart: {
        type: 'column',
        backgroundColor: 'transparent',
        height: 300,
    },
    title: {
        text: 'Antrian per Layanan Hari Ini',
        style: { color: '#fff', fontSize: '16px', fontWeight: 'bold' },
    },
    xAxis: {
        categories: props.charts?.queueByService?.map(s => s.name) || [],
        labels: { style: { color: '#bfdbfe' } },
        lineColor: '#60a5fa',
    },
    yAxis: {
        title: { text: 'Jumlah', style: { color: '#bfdbfe' } },
        labels: { style: { color: '#bfdbfe' } },
        gridLineColor: '#60a5fa',
        gridLineWidth: 0.5,
    },
    series: [{
        name: 'Antrian',
        data: props.charts?.queueByService?.map(s => s.total) || [],
        color: '#3b82f6',
    }],
    legend: { itemStyle: { color: '#bfdbfe' } },
    credits: { enabled: false },
}));

// Chart 3: Pie Chart - Status Antrian
const statusChartOptions = computed(() => ({
    chart: {
        type: 'pie',
        backgroundColor: 'transparent',
        height: 300,
    },
    title: {
        text: 'Status Antrian Real-time',
        style: { color: '#fff', fontSize: '16px', fontWeight: 'bold' },
    },
    plotOptions: {
        pie: {
            dataLabels: {
                enabled: true,
                format: '{point.name}: {point.y}',
                style: { color: '#fff', fontSize: '12px' },
            },
        },
    },
    series: [{
        name: 'Total',
        data: props.charts?.queueStatus?.map(s => ({
            name: s.status,
            y: s.total,
        })) || [],
        colors: ['#fbbf24', '#60a5fa', '#34d399', '#a78bfa', '#f87171'],
    }],
    legend: { itemStyle: { color: '#bfdbfe' } },
    credits: { enabled: false },
}));
</script>

<template>
    <DashboardLayout title="Dashboard">
        <div class="space-y-6">
            <!-- Page Header -->
            <div class="bg-white/10 backdrop-blur-lg rounded-2xl border border-white/20 p-6">
                <h1 class="text-2xl font-bold text-white">Dashboard</h1>
                <p class="text-blue-100 mt-1">Selamat datang di Z-Health Queue Management System</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Card 1: Total Layanan -->
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 hover:bg-white/20 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium">Total Layanan</p>
                        <p class="text-3xl font-bold text-white mt-2">{{ stats.total_services }}</p>
                        <p class="text-green-300 text-xs mt-2">Layanan aktif</p>
                    </div>
                    <div class="bg-blue-500/20 p-3 rounded-xl">
                        <svg class="w-8 h-8 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Card 2: Total Loket -->
            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 hover:bg-white/20 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium">Total Loket</p>
                        <p class="text-3xl font-bold text-white mt-2">{{ stats.total_counters }}</p>
                        <p class="text-blue-300 text-xs mt-2">{{ stats.active_counters }} aktif sekarang</p>
                    </div>
                    <div class="bg-purple-500/20 p-3 rounded-xl">
                        <svg class="w-8 h-8 text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Card 3: Antrian Hari Ini -->
            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 hover:bg-white/20 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium">Antrian Hari Ini</p>
                        <p class="text-3xl font-bold text-white mt-2">{{ stats.total_queue_today }}</p>
                        <p class="text-yellow-300 text-xs mt-2">Tiket diterbitkan</p>
                    </div>
                    <div class="bg-yellow-500/20 p-3 rounded-xl">
                        <svg class="w-8 h-8 text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Card 4: Loket Aktif -->
            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 hover:bg-white/20 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium">Loket Sedang Buka</p>
                        <p class="text-3xl font-bold text-white mt-2">{{ stats.active_counters }}</p>
                        <p class="text-green-300 text-xs mt-2">Sedang melayani</p>
                    </div>
                    <div class="bg-green-500/20 p-3 rounded-xl">
                        <svg class="w-8 h-8 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Chart 1: Tren 7 Hari -->
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20">
                    <Chart :options="trendChartOptions" />
                </div>

                <!-- Chart 2: Antrian per Layanan -->
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20">
                    <Chart :options="serviceChartOptions" />
                </div>
            </div>

            <!-- Chart 3: Status Antrian (Full Width) -->
            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20">
                <Chart :options="statusChartOptions" />
            </div>

            <!-- Recent Activity -->
            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20">
                <h3 class="text-xl font-semibold text-white mb-4">Aktivitas Terakhir</h3>
                <div v-if="recentActivities.length > 0" class="space-y-4">
                    <div v-for="(activity, index) in recentActivities" :key="index" class="flex items-start space-x-3">
                        <div class="w-2 h-2 bg-blue-400 rounded-full mt-2"></div>
                        <div class="flex-1">
                            <p class="text-white text-sm">{{ activity.description }}</p>
                            <p class="text-blue-200 text-xs mt-1">{{ activity.time }}</p>
                        </div>
                    </div>
                </div>
                <div v-else class="text-center py-8">
                    <p class="text-blue-200 text-sm">Belum ada aktivitas hari ini</p>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>
