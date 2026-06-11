local Players = game:GetService("Players")
local ReplicatedStorage = game:GetService("ReplicatedStorage")

local GameConfig = require(ReplicatedStorage:WaitForChild("Shared"):WaitForChild("GameConfig"))
local FollowerService = require(script.Parent:WaitForChild("FollowerService"))
local PowerService = require(script.Parent:WaitForChild("PowerService"))
local WorldBuilder = require(script.Parent:WaitForChild("WorldBuilder"))

Players.CharacterAutoLoads = false

WorldBuilder.build()
PowerService.start()
FollowerService.start()

local function setupPlayer(player: Player)
	player:SetAttribute("Faith", GameConfig.StartingFaith)
	player:SetAttribute("Population", GameConfig.StartingPopulation)
	player:SetAttribute("Era", GameConfig.StartingEra)
	player:SetAttribute("SelectedPower", GameConfig.Powers[1].Id)
end

Players.PlayerAdded:Connect(setupPlayer)

for _, player in Players:GetPlayers() do
	setupPlayer(player)
end

print("[Godlands] Server ready")
