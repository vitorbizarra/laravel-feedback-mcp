<?php

use App\Mcp\Servers\FeedbackServer;
use Laravel\Mcp\Facades\Mcp;

Mcp::web('/mcp/feedback', FeedbackServer::class);
