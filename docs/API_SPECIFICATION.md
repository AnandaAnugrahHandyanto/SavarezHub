

## 17. WebSocket Events

WebSocket connections allow real-time bidirectional communication.

| Event Name | Source | Description | Data Example |
| :--- | :--- | :--- | :--- |
| `Agent Connected` | Agent -> Hub | Triggered when an agent successfully connects. | `{"serverId": "srv-123", "status": "online"}` |
| `Agent Offline` | Agent -> Hub | Triggered when an agent disconnects unexpectedly. | `{"serverId": "srv-123", "status": "offline"}` |
| `Metrics Updated` | Agent -> Hub | Streamed periodically by agent. | `{"serverId": "srv-123", "cpu": 15, "ram": 40}` |
| `Terminal Output` | Agent -> Hub | Raw terminal stream content. | `{"sessionId": "sess-1", "data": "ls -la\n"}` |
| `Notification` | Hub -> User | Real-time system notifications. | `{"id": "notif-9", "message": "Command failed"}` |
| `Logs` | Agent -> Hub | Streamed system or agent logs. | `{"serverId": "srv-123", "log": "..."}` |
| `Command Status` | Hub -> User | Real-time command execution state. | `{"commandId": "cmd-5", "status": "running"}` |

---

## 18. Future API

This section lists planned future API capabilities.

-   **Public API**: Endpoints for third-party developers to access specific Hub functionalities.
-   **GraphQL**: An alternative to REST for complex data fetching requirements.
-   **SDK**: Client libraries (e.g., Python, Node.js) for easier integration with the Savarez Hub API.
-   **Webhook**: Support for outgoing webhooks to notify external systems of Hub events.
-   **External Integration**: Pre-built integrations with third-party tools (e.g., Slack, Discord, Jira).
