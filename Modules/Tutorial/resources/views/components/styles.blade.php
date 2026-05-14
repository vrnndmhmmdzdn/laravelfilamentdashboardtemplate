<style>
    /* Tutorial List View Styles */

    .tutorial-card {
        transition: all 0.3s ease;
        background: linear-gradient(135deg, #fb923c 0%, #ea580c 100%);
    }

    .tutorial-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(251,146,60,0.15);
    }

    .tutorial-card-content {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
    }

    .dark .tutorial-card-content {
        background: rgba(17, 24, 39, 0.95);
    }

    /* ORANGE THEME DewaFilament */
    .video-item:hover {
        background: rgba(251, 146, 60, 0.08); /* orange-400 */
    }
    .video-item.active {
        background: linear-gradient(135deg, #fb923c, #ea580c); /* orange-400 to orange-600 */
        color: white;
    }
    .progress-bar {
        background: linear-gradient(90deg, #fb923c, #ea580c); /* orange-400 to orange-600 */
    }
    .video-count-badge {
        background: linear-gradient(45deg, #fb923c, #ea580c);
    }
    .plyr__control--overlaid {
        background: rgba(251, 146, 60, 0.9); /* orange-400 */
    }
    .plyr__control--overlaid:hover {
        background: rgba(234, 88, 12, 1); /* orange-600 */
    }

    .search-container {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
    }

    .glass-effect {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .dark .glass-effect {
        background: rgba(0, 0, 0, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }


    .video-sidebar {
        max-height: calc(100vh - 200px);
        overflow-y: auto;
    }

    .video-item {
        transition: all 0.2s ease;
    }

    .video-item:hover {
        background: rgba(59, 130, 246, 0.1);
    }

    .video-item.active {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: white;
    }

    .video-player-container {
        background: #000;
        border-radius: 12px;
        overflow: hidden;
    }

    .video-player-container .aspect-video {
        position: relative;
        padding-bottom: 56.25%; /* 16:9 aspect ratio */
        height: 0;
        overflow: hidden;
    }

    .video-player-container .aspect-video iframe,
    .video-player-container .aspect-video #youtube-player {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .progress-bar {
        background: linear-gradient(90deg, #fb923c, #ea580c);
    }

    .glass-panel {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .dark .glass-panel {
        background: rgba(17, 24, 39, 0.95);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* Custom Plyr styling */
    .plyr {
        border-radius: 12px;
    }

    .plyr--video {
        background: #000;
    }

    .plyr__control--overlaid {
        background: rgba(0, 123, 255, 0.8);
    }

    .plyr__control--overlaid:hover {
        background: rgba(0, 123, 255, 1);
    }

    /* Custom scrollbar */
    .video-sidebar::-webkit-scrollbar {
        width: 6px;
    }

    .video-sidebar::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 3px;
    }

    .video-sidebar::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }

    .video-sidebar::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    .dark .video-sidebar::-webkit-scrollbar-track {
        background: #1e293b;
    }

    .dark .video-sidebar::-webkit-scrollbar-thumb {
        background: #475569;
    }

    .dark .video-sidebar::-webkit-scrollbar-thumb:hover {
        background: #64748b;
    }


</style>