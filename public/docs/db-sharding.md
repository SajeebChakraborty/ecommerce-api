\# Database Sharding Strategy



\## Approach

Products → shard by vendor\_id  

Orders → shard by customer\_id  



\## Example

shard\_1: vendor\_id 1–1000  

shard\_2: vendor\_id 1001–2000  



Use a ShardManager service to route queries.



