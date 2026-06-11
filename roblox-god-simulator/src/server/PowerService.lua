local Players = game:GetService("Players")
local ReplicatedStorage = game:GetService("ReplicatedStorage")

local GameConfig = require(ReplicatedStorage:WaitForChild("Shared"):WaitForChild("GameConfig"))
local WorldBuilder = require(script.Parent:WaitForChild("WorldBuilder"))

local PowerService = {}

local cooldownsByUserId = {}

local function getPowerConfig(powerId: string)
	for _, power in GameConfig.Powers do
		if power.Id == powerId then
			return power
		end
	end

	return nil
end

local function getRemotes()
	local remotes = ReplicatedStorage:FindFirstChild("Remotes")
	if not remotes then
		remotes = Instance.new("Folder")
		remotes.Name = "Remotes"
		remotes.Parent = ReplicatedStorage
	end

	local usePower = remotes:FindFirstChild("UsePower")
	if not usePower then
		usePower = Instance.new("RemoteEvent")
		usePower.Name = "UsePower"
		usePower.Parent = remotes
	end

	return usePower
end

local function getCooldownTable(player: Player)
	local userCooldowns = cooldownsByUserId[player.UserId]
	if not userCooldowns then
		userCooldowns = {}
		cooldownsByUserId[player.UserId] = userCooldowns
	end

	return userCooldowns
end

local function canSpend(player: Player, power)
	local faith = player:GetAttribute("Faith") or 0
	return faith >= power.Cost
end

local function spendFaith(player: Player, amount: number)
	local currentFaith = player:GetAttribute("Faith") or 0
	player:SetAttribute("Faith", math.max(0, currentFaith - amount))
end

local function addFaith(player: Player, amount: number)
	local currentFaith = player:GetAttribute("Faith") or 0
	player:SetAttribute("Faith", currentFaith + amount)
end

local function addPopulation(player: Player, amount: number)
	local population = player:GetAttribute("Population") or 0
	player:SetAttribute("Population", math.max(0, population + amount))
end

local function applyLife(player: Player, targetPosition: Vector3, power)
	local spawned = 0
	for index = 1, 3 do
		local angle = (math.pi * 2 / 3) * index
		local offset = Vector3.new(math.cos(angle) * 3.5, 0, math.sin(angle) * 3.5)
		WorldBuilder.createFollower(targetPosition + offset, power.Accent)
		spawned += 1
	end

	addPopulation(player, spawned)
	WorldBuilder.createRain(targetPosition)
end

local function applyLightning(player: Player, targetPosition: Vector3, power)
	WorldBuilder.createLightning(targetPosition)
	WorldBuilder.createScorch(targetPosition, power.Radius)
	WorldBuilder.damageNature(targetPosition, power.Radius)

	local killed = 0
	for _, follower in WorldBuilder.getFollowersInRadius(targetPosition, power.Radius) do
		WorldBuilder.killFollower(follower)
		killed += 1
	end

	if killed > 0 then
		addPopulation(player, -killed)
	else
		addFaith(player, 4)
	end
end

local function applyRain(player: Player, targetPosition: Vector3, power)
	WorldBuilder.createRain(targetPosition)
	addFaith(player, 12)
end

local function applyMeteor(player: Player, targetPosition: Vector3, power)
	WorldBuilder.createMeteor(targetPosition)
	WorldBuilder.createCrater(targetPosition, power.Radius)
	WorldBuilder.damageNature(targetPosition, power.Radius)

	local killed = 0
	for _, follower in WorldBuilder.getFollowersInRadius(targetPosition, power.Radius) do
		WorldBuilder.killFollower(follower)
		killed += 1
	end

	addPopulation(player, -killed)
end

local powerHandlers = {
	life = applyLife,
	lightning = applyLightning,
	rain = applyRain,
	meteor = applyMeteor,
}

local function handlePower(player: Player, powerId: string, targetPosition: Vector3)
	if typeof(powerId) ~= "string" or typeof(targetPosition) ~= "Vector3" then
		return
	end

	local power = getPowerConfig(powerId)
	if not power then
		return
	end

	local clampedPosition = WorldBuilder.clampToIsland(targetPosition)
	if not WorldBuilder.isInsideIsland(clampedPosition) then
		return
	end

	local now = os.clock()
	local userCooldowns = getCooldownTable(player)
	local readyAt = userCooldowns[powerId] or 0
	if now < readyAt then
		return
	end

	if not canSpend(player, power) then
		return
	end

	local handler = powerHandlers[powerId]
	if not handler then
		return
	end

	userCooldowns[powerId] = now + power.Cooldown
	spendFaith(player, power.Cost)
	player:SetAttribute("SelectedPower", powerId)
	player:SetAttribute("LastPower", powerId)

	handler(player, clampedPosition, power)
end

function PowerService.start()
	local usePower = getRemotes()
	usePower.OnServerEvent:Connect(handlePower)

	Players.PlayerRemoving:Connect(function(player)
		cooldownsByUserId[player.UserId] = nil
	end)

	print("[Godlands] PowerService ready")
end

return PowerService
